@extends('admin.layouts.master')

@section('title','Sửa danh mục')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Sửa danh mục</h1>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('admin.category.update',$category->id_danhmuc) }}" method="POST">
    @csrf @method('PUT')
    <div class="form-group">
        <label for="tendanhmuc">Tên danh mục</label>
        <input type="text" name="tendanhmuc" class="form-control" value="{{ $category->tendanhmuc }}" required>
    </div>
    <div class="form-group">
        <label for="hadanhmuc">Hình ảnh danh mục</label>
        <input type="text" name="hadanhmuc" class="form-control" value="{{ $category->hadanhmuc }}">
    </div>
    <div class="form-group">
        <label for="tinhtrang2">Tình trạng</label>
        <select name="tinhtrang2" class="form-control">
            <option value="1" {{ $category->tinhtrang2 == 1 ? 'selected' : '' }}>Kích hoạt</option>
            <option value="0" {{ $category->tinhtrang2 == 0 ? 'selected' : '' }}>Ẩn</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
<a href="{{ route('admin.category.index') }}" class="btn btn-secondary">
    Quay lại
</a>
</form>
@endsection
