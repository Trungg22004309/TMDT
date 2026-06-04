@extends('admin.layouts.master')

@section('title','Chi tiết đơn hàng')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Chi tiết đơn hàng #{{ $order->id_donhang }}</h1>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Khách hàng:</strong> {{ $order->customer->tenkhachhang ?? '' }}</p>
        <p><strong>Tổng tiền:</strong> {{ number_format($order->tongtien) }} VNĐ</p>
        <p><strong>Ngày đặt:</strong> {{ $order->ngaydat }}</p>
        <p><strong>Trạng thái:</strong> {{ $order->trangthai == 1 ? 'Hoàn thành' : 'Đang xử lý' }}</p>
    </div>
</div>

<h4>Chi tiết đơn hàng</h4>
<table class="table">
    <thead>
        <tr>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá bán</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->details as $detail)
        <tr>
            <td>{{ optional($detail->product)->tensanpham }}</td>
            <td>{{ $detail->soluong }}</td>
            <td>{{ number_format($detail->giaban) }} VNĐ</td>
            <td>{{ number_format($detail->soluong * $detail->giaban) }} VNĐ</td>
        </tr>
        @endforeach
    </tbody>
</table>


<a href="{{ route('admin.order.index') }}" class="btn btn-secondary">Quay lại</a>
@endsection
