<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Danh sách đơn hàng
    public function index()
    {
        $orders = Order::with('customer')
            ->orderBy('ngaydat', 'desc')
            ->get();

        return view('admin.donhang.index', compact('orders'));
    }

    // Xem chi tiết đơn hàng
    public function show($id)
    {
        $order = Order::with([
            'customer',
            'products',
            'details'
        ])->findOrFail($id);

        return view('admin.donhang.show', compact('order'));
    }

    // Form thêm mới
    public function create()
    {
        $customers = User::all();

        return view('admin.donhang.create', compact('customers'));
    }

    // Lưu đơn hàng mới
    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:tbl_dangky,user_id',
            'tongtien'   => 'required|numeric',
            'trangthai'  => 'required|in:0,1,2,3',
            'ngaydat'    => 'required|date',
            'ghichu'     => 'nullable|string',
            'mavandon'   => 'nullable|string|max:100',
        ]);

        Order::create([
            'user_id'   => $request->user_id,
            'tongtien'  => $request->tongtien,
            'trangthai' => $request->trangthai,
            'ngaydat'   => $request->ngaydat,
            'ghichu'    => $request->ghichu,
            'mavandon'  => $request->mavandon,
        ]);

        return redirect()
            ->route('admin.order.index')
            ->with('success', 'Thêm đơn hàng thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $customers = User::all();

        return view('admin.donhang.edit', compact('order', 'customers'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'trangthai' => 'required|in:0,1,2,3',
            'ghichu'    => 'nullable|string',
            'mavandon'  => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'trangthai' => $request->trangthai,
            'ghichu'    => $request->ghichu,
            'mavandon'  => $request->mavandon,
        ]);

        return redirect()
            ->route('admin.order.index')
            ->with('success', 'Cập nhật đơn hàng thành công');
    }

    // Xóa
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()
            ->route('admin.order.index')
            ->with('success', 'Xóa đơn hàng thành công');
    }
    public function print($id)
{
    $order = Order::with([
        'customer',
        'details.product'
    ])->findOrFail($id);

    return view('admin.donhang.print', compact('order'));
}
}