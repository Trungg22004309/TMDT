@extends('admin.layouts.master')

@section('title', 'Danh sách đơn hàng')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Danh sách đơn hàng</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered" id="dataTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id_donhang }}</td>
                    <td>{{ $order->customer->tenkhachhang ?? '' }}</td>
                    <td>{{ number_format($order->tongtien) }} VNĐ</td>
                    <td>{{ $order->ngaydat }}</td>
                    <td>{{ $order->trangthai == 1 ? 'Hoàn thành' : 'Đang xử lý' }}</td>
                    <td>
                        <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-info">Xem</a>
                        <a href="{{ route('admin.order.edit', $order) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('admin.order.destroy', $order) }}" method="POST">

                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Xóa đơn hàng này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable();
        });
    </script>
@endpush