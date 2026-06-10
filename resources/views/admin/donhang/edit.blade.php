@extends('admin.layouts.master')

@section('title','Sửa đơn hàng')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    Cập nhật đơn hàng #{{ $order->id }}
</h1>

<form action="{{ route('admin.order.update',['order'=>$order->id]) }}" method="POST">
    @csrf @method('PUT')

    <div class="form-group">
        <label for="trangthai">Trạng thái</label>
        <select name="trangthai" class="form-control">
            <option value="0" {{ $order->trangthai == 0 ? 'selected' : '' }}>
                Chờ xác nhận
            </option>

            <option value="1" {{ $order->trangthai == 1 ? 'selected' : '' }}>
                Đang giao hàng
            </option>

            <option value="2" {{ $order->trangthai == 2 ? 'selected' : '' }}>
                Hoàn thành
            </option>

            <option value="3" {{ $order->trangthai == 3 ? 'selected' : '' }}>
                Đã hủy
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="ghichu">Ghi chú</label>
        <textarea name="ghichu" class="form-control">{{ $order->ghichu }}</textarea>
    </div>

    <div class="form-group">
        <label for="mavandon">Mã vận đơn</label>
        <input type="text" name="mavandon" class="form-control" value="{{ $order->mavandon }}">
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>


@endsection
