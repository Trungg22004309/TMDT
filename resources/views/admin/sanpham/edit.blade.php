@extends('admin.layouts.master')

@section('title','Sửa sản phẩm')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Sửa sản phẩm</h1>

<form action="{{ route('admin.product.update',$product->id_sanpham) }}" method="POST">
    @csrf 
    @method('PUT')

    <div class="form-group">
        <label for="tensanpham">Tên sản phẩm</label>
        <input type="text" name="tensanpham" class="form-control" value="{{ $product->tensanpham }}" required>
    </div>

    <div class="form-group">
        <label for="id_danhmuc">Danh mục</label>
        <select name="id_danhmuc" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id_danhmuc }}" {{ $product->id_danhmuc == $cat->id_danhmuc ? 'selected' : '' }}>
                    {{ $cat->tendanhmuc }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="id_thuonghieu">Thương hiệu</label>
        <select name="id_thuonghieu" class="form-control" required>
            @foreach($brands as $brand)
                <option value="{{ $brand->id_thuonghieu }}" {{ $product->id_thuonghieu == $brand->id_thuonghieu ? 'selected' : '' }}>
                    {{ $brand->tenthuonghieu }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Cập nhật</button>
    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection
