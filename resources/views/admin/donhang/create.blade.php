@extends('admin.layouts.master')

@section('title','Thêm đơn hàng')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Thêm đơn hàng</h1>

<form action="{{ route('admin.order.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="id_khachhang">Khách hàng</label>
        <select name="id_khachhang" class="form-control" required>
            @foreach($customers as $customer)
                <option value="{{ $customer->id_khachhang }}">{{ $customer->tenkhachhang }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="tongtien">Tổng tiền</label>
        <input type="number" name="tongtien" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="ngaydat">Ngày đặt</label>
        <input type="date" name="ngaydat" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="trangthai">Trạng thái</label>
        <select name="trangthai" class="form-control">
            <option value="0">Đang xử lý</option>
            <option value="1">Hoàn thành</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Lưu</button>
    <a href="{{ route('admin.order.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection
