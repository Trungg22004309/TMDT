@extends('admin.layouts.master')

@section('title','Chi tiết khách hàng')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Chi tiết khách hàng #{{ $customer->id }}</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Họ tên:</strong> {{ $customer->hoten }}</p>
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Số điện thoại:</strong> {{ $customer->sdt }}</p>
            <p><strong>Địa chỉ:</strong> {{ $customer->diachi }}</p>
        </div>
    </div>

    <a href="{{ route('customer.index') }}" class="btn btn-secondary mt-3">Quay lại</a>
</div>
@endsection
