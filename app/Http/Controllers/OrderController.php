<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;

class OrderController extends Controller
{
    public function history()
    {
        $user_id = Auth::id();
        $orders = Order::where('user_id', $user_id)->orderBy('ngaydat','desc')->get();
        return view('orders.history', compact('orders'));
    }

    public function cancel(Request $request)
    {
        $id_huy = (int)$request->id_donhang;
        $user_id = Auth::id();

        $order = Order::where('id',$id_huy)
                      ->where('user_id',$user_id)
                      ->where('trangthai',0)
                      ->first();

        if ($order) {
            $order->update(['trangthai'=>3]);

            // Hoàn lại số lượng sản phẩm
            $details = OrderDetail::where('donhang_id',$id_huy)->get();
            foreach ($details as $ct) {
                Product::where('id_sanpham',$ct->product_id)
                    ->increment('soluong',$ct->soluong);
                Product::where('id_sanpham',$ct->product_id)
                    ->update(['tinhtrang'=>1]);
            }

            return redirect()->route('orders.history')->with('success','Hủy đơn hàng thành công!');
        }

        return redirect()->route('orders.history')->withErrors(['Đơn hàng này không thể hủy!']);
    }
}
