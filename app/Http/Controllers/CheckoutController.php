<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Promo;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product')->where('user_id',$user->user_id)->first();
        return view('checkout.index', compact('user','cart'));
    }

    public function updateAddress(Request $request)
    {
        $request->validate(['new_address'=>'required|string|max:255']);
        $user = Auth::user();
        $user->update(['diachi'=>$request->new_address]); // dùng đúng cột DB
        return back()->with('success','Địa chỉ đã được cập nhật');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'product_id'=>'required|integer',
            'action'=>'required|in:increase,decrease'
        ]);
        $cart = Cart::where('user_id',Auth::id())->first();
        $item = $cart->items()->where('product_id',$request->product_id)->first();
        if($item){
            if($request->action=='increase'){
                $item->quantity++;
            } else {
                $item->quantity = max(1,$item->quantity-1);
            }
            $item->save();
        }
        return back();
    }

    public function removeItem(Request $request)
    {
        $request->validate(['product_id'=>'required|integer']);
        $cart = Cart::where('user_id',Auth::id())->first();
        $cart->items()->where('product_id',$request->product_id)->delete();
        return back()->with('success','Đã xoá sản phẩm khỏi giỏ hàng');
    }

    public function applyPromo(Request $request)
    {
        $code = strtoupper(trim($request->promo_code));
        $promo = Promo::where('magiamgia',$code)->where('tinhtrang',1)->first(); // dùng đúng cột
        if($promo){
            $subtotal = Cart::where('user_id',Auth::id())->first()
                        ->items->sum(fn($i)=>$i->quantity*$i->product->giasanpham);

            if($promo->loaigiam=='phan_tram'){
                $discount = $subtotal * ($promo->mucgiam/100);
            } else {
                $discount = $promo->mucgiam;
            }
            session(['discount'=>$discount]);
            return back()->with('success','Áp dụng mã giảm giá thành công');
        }
        return back()->withErrors('Mã giảm giá không hợp lệ');
    }

    public function confirmOrder(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id',Auth::id())->first();
        if(!$cart || $cart->items->isEmpty()){
            return back()->withErrors('Giỏ hàng trống');
        }

        $subtotal = $cart->items->sum(fn($i)=>$i->quantity*$i->product->giasanpham);
        $shipping = $request->shipping_fee ?? 0;
        $discount = $request->discount ?? 0;
        $finalTotal = $subtotal + $shipping - $discount;

        $order = Order::create([
            'user_id' => Auth::id(), // sẽ lấy đúng user_id từ bảng tbl_dangky
            'hoten'   => Auth::user()->tenkhachhang,
            'sdt'     => Auth::user()->dienthoai,
            'diachi'  => Auth::user()->diachi,
            'tongtien'=> $finalTotal,
            'trangthai'=> 0, // 0 = chờ duyệt
            'ngaydat' => now(),
            'hinhthucthanhtoan' => $request->payment_method,
            'ghichu'   => $request->ghichu ?? '',
            'mavandon' => $request->mavandon ?? ''
        ]);
  

        foreach($cart->items as $item){
            OrderDetail::create([
                'donhang_id'=>$order->id,
                'product_id'=>$item->product_id,
                'soluong'=>$item->quantity,
                'giaban'=>$item->product->giasanpham
            ]);
            // trừ tồn kho
            $item->product->decrement('soluong',$item->quantity);
        }

        $cart->items()->delete();

        if($request->payment_method=='COD'){
            return redirect()->route('orders.history')->with('success','Đặt hàng thành công! Vui lòng chờ xác nhận.');
        } else {
            // VNPay tích hợp
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $vnp_TmnCode = "CGXZLS0Z";
            $vnp_HashSecret = "XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN";
            $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
            $vnp_Returnurl = route('checkout.vnpayReturn');

            $vnp_TxnRef = $order->id;
            $vnp_OrderInfo = "Thanh toan don hang TCLOCK ".$order->id;
            $vnp_OrderType = 'billpayment';
            $vnp_Amount = $finalTotal * 100;
            $vnp_Locale = 'vn';
            $vnp_IpAddr = request()->ip();

            $inputData = [
                "vnp_Version"=>"2.1.0",
                "vnp_TmnCode"=>$vnp_TmnCode,
                "vnp_Amount"=>$vnp_Amount,
                "vnp_Command"=>"pay",
                "vnp_CreateDate"=>date('YmdHis'),
                "vnp_CurrCode"=>"VND",
                "vnp_IpAddr"=>$vnp_IpAddr,
                "vnp_Locale"=>$vnp_Locale,
                "vnp_OrderInfo"=>$vnp_OrderInfo,
                "vnp_OrderType"=>$vnp_OrderType,
                "vnp_ReturnUrl"=>$vnp_Returnurl,
                "vnp_TxnRef"=>$vnp_TxnRef
            ];

            ksort($inputData);
            $hashdata = urldecode(http_build_query($inputData));
            $vnpSecureHash = hash_hmac('sha512',$hashdata,$vnp_HashSecret);
            $vnp_Url = $vnp_Url."?".http_build_query($inputData)."&vnp_SecureHash=".$vnpSecureHash;

            return redirect()->away($vnp_Url);
        }
    }

    public function vnpayReturn(Request $request)
    {
        $vnp_HashSecret = "XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN";
        $inputData = $request->only(array_filter(array_keys($request->all()),fn($k)=>str_starts_with($k,'vnp_')));
        $vnp_SecureHash = $request->vnp_SecureHash;
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $hashData = urldecode(http_build_query($inputData));
        $secureHash = hash_hmac('sha512',$hashData,$vnp_HashSecret);

        $orderId = $request->vnp_TxnRef;
        if($secureHash==$vnp_SecureHash){
            if($request->vnp_ResponseCode=='00'){
                Order::where('id',$orderId)->update(['trangthai'=>'1']); // 1 = đã thanh toán
                return redirect()->route('orders.history')->with('success','Thanh toán VNPay thành công!');
            } else {
                Order::where('id',$orderId)->update(['trangthai'=>'3']); // 3 = hủy
                // trả lại tồn kho
                foreach(OrderDetail::where('donhang_id',$orderId)->get() as $ct){
                    $ct->product->increment('soluong',$ct->soluong);
                }
                return redirect()->route('orders.history')->withErrors('Giao dịch bị hủy, đơn hàng không thành công.');
            }
        } else {
            return redirect()->route('orders.history')->withErrors('Chữ ký không hợp lệ!');
        }
    }
}
