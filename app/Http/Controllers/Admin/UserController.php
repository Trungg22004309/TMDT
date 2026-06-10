<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Danh sách khách hàng
    public function index()
    {
        $customers = User::all();
        return view('admin.customer.index', compact('customers'));
    }

    // Form thêm mới
    public function create()
    {
        return view('admin.customer.create');
    }

    // Lưu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'tenkhachhang' => 'required|string|max:255',
            'email' => 'required|email|unique:tbl_dangky,email',
            'dienthoai' => 'nullable|string|max:20',
            'diachi' => 'nullable|string|max:255',
            'phanquyen' => 'required|in:0,1,2',
        ]);

        User::create($request->only(['tenkhachhang','email','matkhau','diachi','dienthoai','phanquyen']));

        return redirect()->route('customer.index')->with('success','Thêm khách hàng thành công');
    }

    // Xem chi tiết
    public function show($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customer.show', compact('customer'));
    }

    // Form sửa
    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customer.edit', compact('customer'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'tenkhachhang' => 'required|string|max:255',
            'email' => 'required|email|unique:tbl_dangky,email,'.$id.',user_id',
            'dienthoai' => 'nullable|string|max:20',
            'diachi' => 'nullable|string|max:255',
            'phanquyen' => 'required|in:0,1,2',
        ]);

        $customer = User::findOrFail($id);
        $customer->update($request->only(['tenkhachhang','email','dienthoai','diachi','phanquyen']));

        return redirect()->route('customer.index')->with('success','Cập nhật khách hàng thành công');
    }

    // Xóa
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('customer.index')->with('success','Xóa khách hàng thành công');
    }
    public function toggleStatus($id)
{
    $customer = User::findOrFail($id);

    $customer->trangthai = !$customer->trangthai;

    $customer->save();

    return redirect()
        ->route('admin.customer.index')
        ->with('success','Cập nhật trạng thái thành công');
}
}

