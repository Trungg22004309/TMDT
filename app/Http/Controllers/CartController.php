<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, $id)
{
    $request->validate([
        'soluong' => 'required|integer|min:1'
    ]);

    $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

    // thêm hoặc cập nhật sản phẩm trong giỏ
    $item = $cart->items()->where('product_id', $id)->first();
    if ($item) {
        $item->quantity += $request->soluong;
        $item->save();
    } else {
        $cart->items()->create([
            'product_id' => $id,
            'quantity' => $request->soluong
        ]);
    }

    // kiểm tra action_type
    if ($request->action_type === 'buy_now') {
        // chuyển thẳng tới trang checkout
        return redirect()->route('checkout.index');
    }

    // mặc định: thêm giỏ hàng xong quay lại trang sản phẩm
    return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng');
}

    public function remove($id)
{
    $cart = Cart::where('user_id', Auth::id())->first();

    if ($cart) {
        $item = $cart->items()->where('id', $id)->first();
        if ($item) {
            $item->delete();
            return back()->with('success','Đã xóa sản phẩm khỏi giỏ hàng');
        }
    }

    return back()->withErrors(['Không tìm thấy sản phẩm trong giỏ hàng']);
}

}
