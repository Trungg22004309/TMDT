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
                <th>STT</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Mã giảm giá</th>
                <th>Giảm giá</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $order->customer->tenkhachhang ?? '' }}</td>

                    <td>{{ number_format($order->tongtien) }} VNĐ</td>

                    {{-- MÃ GIẢM GIÁ --}}
                    <td>
                        {{ $order->magiamgia ?? 'Không dùng' }}
                    </td>

                    {{-- SỐ TIỀN GIẢM --}}
                    <td>
                        {{ number_format($order->sotiengiam ?? 0) }} VNĐ
                    </td>

                    <td>{{ $order->ngaydat }}</td>

                    <td>
                        @switch($order->trangthai)
                            @case(0)
                                Chờ xác nhận
                                @break

                            @case(1)
                                Đang giao hàng
                                @break

                            @case(2)
                                Hoàn thành
                                @break

                            @case(3)
                                Đã hủy
                                @break
                        @endswitch
                    </td>

                    <td>
                        <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-info">Xem</a>

                        <a href="{{ route('admin.order.edit', $order) }}" class="btn btn-sm btn-warning">Sửa</a>

                        <a href="{{ route('admin.order.print', $order->id) }}"
                           class="btn btn-sm btn-secondary"
                           target="_blank">
                            In
                        </a>

                        <form action="{{ route('admin.order.destroy', $order) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Xóa đơn hàng này?')">
                                Xóa
                            </button>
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