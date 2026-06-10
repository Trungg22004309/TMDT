@extends('admin.layouts.master')

@section('title', 'Sửa khách hàng')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Sửa khách hàng #{{ $customer->user_id }}</h1>

        <form action="{{ route('admin.customer.update', $customer->user_id) }}" method="POST">
            @csrf 
            @method('PUT')

            <div class="form-group">
                <label for="tenkhachhang">Tên khách hàng</label>
                <input type="text" name="tenkhachhang" class="form-control" value="{{ $customer->tenkhachhang }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $customer->email }}" required>
            </div>

            <div class="form-group">
                <label for="dienthoai">Điện thoại</label>
                <input type="text" name="dienthoai" class="form-control" value="{{ $customer->dienthoai }}">
            </div>

            <div class="form-group">
                <label for="diachi">Địa chỉ</label>
                <input type="text" name="diachi" class="form-control" value="{{ $customer->diachi }}">
            </div>

            <div class="form-group">
                <label for="phanquyen">Phân quyền</label>
                <select name="phanquyen" class="form-control">
    <option value="0" {{ $customer->phanquyen == 0 ? 'selected' : '' }}>
        User
    </option>

    <option value="1" {{ $customer->phanquyen == 1 ? 'selected' : '' }}>
        Admin
    </option>

    <option value="2" {{ $customer->phanquyen == 2 ? 'selected' : '' }}>
        Nhân viên
    </option>
</select>
            </div>

            <button type="submit" class="btn btn-success">Cập nhật</button>
            <a href="{{ route('admin.customer.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
