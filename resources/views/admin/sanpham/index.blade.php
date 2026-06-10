@extends('admin.layouts.master')

@section('title','Danh sách sản phẩm')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="h3 text-gray-800">
            Danh sách sản phẩm
        </h1>

        <a href="{{ route('admin.product.create') }}"
           class="btn btn-primary">

            + Thêm sản phẩm

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card shadow mb-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable">
    <thead>
        <tr>
            <th>STT</th>
            <th>Ảnh</th>
            <th>Mã SP</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Thương hiệu</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>

        @foreach($products as $product)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                @if($product->hinhanh)
                    <img
                        src="{{ asset('uploadssp/'.$product->hinhanh) }}"
                        width="70">
                @endif
            </td>

            <td>{{ $product->masanpham }}</td>

            <td>{{ $product->tensanpham }}</td>

            <td>{{ $product->category->tendanhmuc ?? '' }}</td>

            <td>{{ $product->brand->tenthuonghieu ?? '' }}</td>

            <td>
                {{ number_format($product->giasanpham) }} VNĐ
            </td>

            <td>{{ $product->soluong }}</td>

            <td>
                @if($product->tinhtrang == 1)
                    <span class="badge badge-success">
                        Hiển thị
                    </span>
                @else
                    <span class="badge badge-danger">
                        Ẩn
                    </span>
                @endif
            </td>

            <td>

                <a href="{{ route('admin.product.edit',$product->id_sanpham) }}"
                    class="btn btn-warning btn-sm">
                    Sửa
                </a>

                <form
                    action="{{ route('admin.product.destroy',$product->id_sanpham) }}"
                    method="POST"
                    style="display:inline-block">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Xóa sản phẩm này?')">

                        Xóa

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>
</table>
            </div>

        </div>

    </div>

</div>
@push('scripts')
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            language: {
                lengthMenu: "Hiển thị _MENU_ dòng",
                search: "Tìm kiếm:",
                info: "Hiển thị _START_ đến _END_ của _TOTAL_ sản phẩm",
                paginate: {
                    previous: "Trước",
                    next: "Sau"
                }
            }
        });
    });
</script>
@endpush
@endsection