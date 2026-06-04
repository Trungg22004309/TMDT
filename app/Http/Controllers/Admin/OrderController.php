<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;


class OrderController extends Controller
{
    // Danh sách đơn hàng
    public function index()
    {
        // Lấy tất cả đơn hàng kèm khách hàng
        $orders = Order::with('customer')->get();
        return view('admin.donhang.index', compact('orders'));
    }

    // Xem chi tiết đơn hàng
    public function show($id)
    {
        // gọi đúng tên quan hệ đã định nghĩa trong model
        $order = Order::with(['customer', 'products', 'details'])->findOrFail($id);
        return view('admin.donhang.show', compact('order'));
    }


    // Form thêm mới (ít dùng vì đơn hàng thường do khách tạo)
    public function create()
    {
        $customers = User::all();
        return view('admin.donhang.create', compact('customers'));
    }

    // Lưu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'id_khachhang' => 'required|exists:tbl_dangky,id_khachhang',
            'tongtien' => 'required|numeric',
            'trangthai' => 'required|in:0,1',
            'ngaydat' => 'required|date',
        ]);

        Order::create($request->only(['id_khachhang', 'tongtien', 'trangthai', 'ngaydat']));

        return redirect()->route('order.index')->with('success', 'Thêm đơn hàng thành công');
    }

    // Form sửa
    public function edit($id)
{
    $order = Order::findOrFail($id);
    $customers = User::all();   // lấy danh sách khách hàng từ model User
    return view('admin.donhang.edit', compact('order','customers'));
}

    // Cập nhật
    public function update(Request $request, $id)
{
    $request->validate([
        'trangthai' => 'required|in:0,1,2',
        'ghichu' => 'nullable|string',
        'mavandon' => 'nullable|string|max:100',
    ]);

    $order = Order::findOrFail($id);
    $order->update($request->only(['trangthai','ghichu','mavandon']));

    return redirect()->route('order.index')->with('success','Cập nhật đơn hàng thành công');
}

    

    // Xóa
    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return redirect()->route('order.index')->with('success', 'Xóa đơn hàng thành công');
    }
}
