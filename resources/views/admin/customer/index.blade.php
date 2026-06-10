@extends('admin.layouts.master')

@section('title', 'Danh sách khách hàng')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Danh sách khách hàng</h1>

        <a href="{{ route('admin.customer.create') }}" class="btn btn-primary mb-3">+ Thêm khách hàng</a>

        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên khách hàng</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Phân quyền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->user_id }}</td>
                        <td>{{ $customer->tenkhachhang }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->dienthoai }}</td>
                        <td>{{ $customer->diachi }}</td>
                        <td>
                            @if($customer->phanquyen == 1)
                                <span class="badge badge-danger">Admin</span>
                            @elseif($customer->phanquyen == 2)
                                <span class="badge badge-warning">Nhân viên</span>
                            @else
                                <span class="badge badge-success">User</span>
                            @endif
                        </td>
                        <td>
                            @if($customer->trangthai == 1)
                                <span class="badge badge-success">Hoạt động</span>
                            @else
                                <span class="badge badge-secondary">Đã khóa</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.customer.edit', $customer->user_id) }}"
                                class="btn btn-sm btn-warning">Sửa</a>
                            <form action="{{ route('admin.customer.toggle-status', $customer->user_id) }}" method="POST"
                                style="display:inline-block">
                                @csrf

                                <button type="submit"
                                    class="btn btn-sm {{ $customer->trangthai ? 'btn-secondary' : 'btn-success' }}">
                                    {{ $customer->trangthai ? 'Khóa' : 'Mở khóa' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.customer.destroy', $customer->user_id) }}" method="POST"
                                style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection