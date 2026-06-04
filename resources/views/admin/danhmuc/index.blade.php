@extends('admin.layouts.master')

@section('title','Danh sách danh mục')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3 text-gray-800">Danh sách danh mục</h1>
    <a href="{{ route('admin.category.create') }}" class="btn btn-primary">+ Thêm danh mục</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->id_danhmuc }}</td>
            <td>{{ $cat->tendanhmuc }}</td>
            <td>
                <a href="{{ route('admin.category.edit',$cat->id_danhmuc) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('admin.category.destroy',$cat->id_danhmuc) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "search": "Tìm kiếm:",
            "lengthMenu": "Hiển thị _MENU_ mục",
            "info": "Trang _PAGE_ / _PAGES_",
            "paginate": {
                "previous": "Trước",
                "next": "Sau"
            }
        }
    });
});
</script>
@endpush
