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
        $user->update(['diachi'=>$request->new_address]); 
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
    
        $promo = Promo::where('magiamgia',$code)
            ->where('tinhtrang',1)
            ->first();
    
        if(!$promo){
            return back()->withErrors([
                'promo_code' => 'Mã giảm giá không hợp lệ'
            ]);
        }
    
        if($promo->soluong <= 0){
            return back()->withErrors([
                'promo_code' => 'Mã giảm giá đã hết lượt sử dụng'
            ]);
        }
    
        if(now()->gt($promo->ngayhethan)){
            return back()->withErrors([
                'promo_code' => 'Mã giảm giá đã hết hạn'
            ]);
        }
    
        $cart = Cart::where('user_id',Auth::id())
            ->with('items.product')
            ->first();
    
        $subtotal = $cart->items->sum(function($item){
            return $item->quantity * $item->product->giasanpham;
        });
    
        if($promo->loaigiam == 'phan_tram'){
            $discount = $subtotal * ($promo->mucgiam / 100);
        }else{
            $discount = $promo->mucgiam;
        }
    
        if($discount > $subtotal){
            $discount = $subtotal;
        }
    
        session([
            'discount' => $discount,
            'promo_code' => $promo->magiamgia,
            'promo_id' => $promo->id_magiamgia
        ]);
    
        return back()->with('success','Áp dụng mã giảm giá thành công');
    }

    public function confirmOrder(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id',Auth::id())->first();
        if(!$cart || $cart->items->isEmpty()){
            return back()->withErrors('Giỏ hàng trống');
        }

        $subtotal = $cart->items->sum(fn($i)=>$i->quantity*$i->product->giasanpham);
        $shipping = $request->shipping_fee ?? 0;
        $discount = session('discount',0);
        $finalTotal = max(0, $subtotal + $shipping - $discount);
      
        $order = Order::create([
            'user_id' => Auth::id(), 
            'hoten'   => Auth::user()->tenkhachhang,
            'sdt'     => Auth::user()->dienthoai,
            'diachi'  => Auth::user()->diachi,
            'tongtien'=> $finalTotal,
            'trangthai'=> 0, 
            'ngaydat' => now(),
            'hinhthucthanhtoan' => $request->payment_method,
            'ghichu'   => $request->ghichu ?? '',
            'mavandon' => $request->mavandon ?? '',
            'magiamgia' => session('promo_code'),
            'sotiengiam' => session('discount',0)
        ]);

        if(session('promo_id')){
            Promo::where('id_magiamgia', session('promo_id'))->decrement('soluong');
        }
  
        foreach($cart->items as $item){
            OrderDetail::create([
                'donhang_id'=>$order->id,
                'product_id'=>$item->product_id,
                'soluong'=>$item->quantity,
                'giaban'=>$item->product->giasanpham
            ]);
            $item->product->decrement('soluong',$item->quantity);
        }

        $cart->items()->delete();

        if($request->payment_method=='COD'){
            session()->forget(['discount', 'promo_code', 'promo_id']);
            return redirect()->route('orders.history')->with('success','Đặt hàng thành công! Vui lòng chờ xác nhận.');
        } else {
            // VNPay tích hợp phiên bản 2.1.0 chuẩn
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
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $vnp_TmnCode,
                "vnp_Amount" => $vnp_Amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $vnp_IpAddr,
                "vnp_Locale" => $vnp_Locale,
                "vnp_OrderInfo" => $vnp_OrderInfo,
                "vnp_OrderType" => $vnp_OrderType,
                "vnp_ReturnUrl" => $vnp_Returnurl,
                "vnp_TxnRef" => $vnp_TxnRef
            ];

            ksort($inputData);
            $query = "";
            $i = 0;
            $hashdata = "";
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }

            $vnp_Url = $vnp_Url . "?" . $query . "vnp_SecureHash=" . hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            
            session()->forget(['discount', 'promo_code', 'promo_id']);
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
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        
        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        $orderId = $request->vnp_TxnRef;
        
        if($secureHash == $vnp_SecureHash){
            if($request->vnp_ResponseCode == '00'){
                Order::where('id',$orderId)->update(['trangthai'=>'1']); 
                return redirect()->route('orders.history')->with('success','Thanh toán VNPay thành công!');
            } else {
                Order::where('id',$orderId)->update(['trangthai'=>'3']); 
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