@extends('admin.layouts.master')

@section('title','Thêm khách hàng')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Thêm khách hàng</h1>

    <form action="{{ route('admin.customer.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="tenkhachhang">Tên khách hàng</label>
            <input type="text" name="tenkhachhang" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="matkhau">Mật khẩu</label>
            <input type="password" name="matkhau" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="dienthoai">Điện thoại</label>
            <input type="text" name="dienthoai" class="form-control">
        </div>

        <div class="form-group">
            <label for="diachi">Địa chỉ</label>
            <input type="text" name="diachi" class="form-control">
        </div>

        <div class="form-group">
            <label for="phanquyen">Phân quyền</label>
            <select name="phanquyen" class="form-control">
                <option value="0">User</option>
                <option value="1">Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('admin.customer.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
