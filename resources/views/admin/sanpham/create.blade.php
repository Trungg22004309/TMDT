@extends('admin.layouts.master')

@section('title','Thêm sản phẩm')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Thêm sản phẩm</h1>

<form action="{{ route('admin.product.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="tensanpham">Tên sản phẩm</label>
        <input type="text" name="tensanpham" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="id_danhmuc">Danh mục</label>
        <select name="id_danhmuc" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id_danhmuc }}">{{ $cat->tendanhmuc }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="id_thuonghieu">Thương hiệu</label>
        <select name="id_thuonghieu" class="form-control" required>
            @foreach($brands as $brand)
                <option value="{{ $brand->id_thuonghieu }}">{{ $brand->tenthuonghieu }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="giasanpham">Giá</label>
        <input type="number" name="giasanpham" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Lưu</button>
    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection
