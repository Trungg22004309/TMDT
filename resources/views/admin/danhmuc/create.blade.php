@extends('admin.layouts.master')

@section('title','Thêm danh mục')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Thêm danh mục</h1>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('admin.category.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="tendanhmuc">Tên danh mục</label>
        <input type="text" name="tendanhmuc" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="hadanhmuc">Hình ảnh danh mục (tùy chọn)</label>
        <input type="text" name="hadanhmuc" class="form-control">
    </div>

    <div class="form-group">
        <label for="tinhtrang2">Tình trạng</label>
        <select name="tinhtrang2" class="form-control">
            <option value="1">Kích hoạt</option>
            <option value="0">Ẩn</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Lưu</button>
    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection
