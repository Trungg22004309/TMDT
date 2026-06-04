@extends('admin.layouts.master')

@section('title','Danh sách sản phẩm')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1 class="h3 text-gray-800">Danh sách sản phẩm</h1>
    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered" id="dataTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Thương hiệu</th>
            <th>Giá</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id_sanpham }}</td>
            <td>{{ $product->tensanpham }}</td>
            <td>{{ $product->category->tendanhmuc ?? '' }}</td>
            <td>{{ $product->brand->tenthuonghieu ?? '' }}</td>
            <td>{{ number_format($product->giasanpham,0,',','.') }} đ</td>
            <td>
                <a href="{{ route('admin.product.edit',$product->id_sanpham) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('admin.product.destroy',$product->id_sanpham) }}" method="POST" style="display:inline-block">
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
