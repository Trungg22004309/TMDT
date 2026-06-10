@extends('admin.layouts.master')

@section('title','Sửa sản phẩm')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Sửa sản phẩm
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.product.update',$product->id_sanpham) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Thông tin sản phẩm -->
        <div class="card shadow mb-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Thông tin sản phẩm
                </h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Mã sản phẩm</label>
                        <input
                            type="text"
                            name="masanpham"
                            class="form-control"
                            value="{{ $product->masanpham }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tên sản phẩm</label>
                        <input
                            type="text"
                            name="tensanpham"
                            class="form-control"
                            value="{{ $product->tensanpham }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Danh mục</label>

                        <select
                            name="id_danhmuc"
                            class="form-control">

                            @foreach($categories as $cat)

                                <option
                                    value="{{ $cat->id_danhmuc }}"
                                    {{ $product->id_danhmuc == $cat->id_danhmuc ? 'selected' : '' }}>

                                    {{ $cat->tendanhmuc }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Thương hiệu</label>

                        <select
                            name="id_thuonghieu"
                            class="form-control">

                            @foreach($brands as $brand)

                                <option
                                    value="{{ $brand->id_thuonghieu }}"
                                    {{ $product->id_thuonghieu == $brand->id_thuonghieu ? 'selected' : '' }}>

                                    {{ $brand->tenthuonghieu }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Giá sản phẩm</label>
                        <input
                            type="number"
                            name="giasanpham"
                            class="form-control"
                            value="{{ $product->giasanpham }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Số lượng</label>
                        <input
                            type="number"
                            name="soluong"
                            class="form-control"
                            value="{{ $product->soluong }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Ảnh hiện tại</label>

                        <br>

                        @if($product->hinhanh)

                            <img
                                src="{{ asset('uploadssp/'.$product->hinhanh) }}"
                                width="150"
                                class="img-thumbnail">

                        @endif

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Thay ảnh mới</label>

                        <input
                            type="file"
                            name="hinhanh"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Trạng thái</label>

                        <select
                            name="tinhtrang"
                            class="form-control">

                            <option
                                value="1"
                                {{ $product->tinhtrang == 1 ? 'selected' : '' }}>
                                Hiển thị
                            </option>

                            <option
                                value="0"
                                {{ $product->tinhtrang == 0 ? 'selected' : '' }}>
                                Ẩn
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

        <!-- Thông số kỹ thuật -->
        <div class="card shadow mb-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Thông số kỹ thuật
                </h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Giới tính</label>
                        <input
                            type="text"
                            name="gioitinh"
                            class="form-control"
                            value="{{ $product->thongso->gioitinh ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Đường kính</label>
                        <input
                            type="text"
                            name="duongkinh"
                            class="form-control"
                            value="{{ $product->thongso->duongkinh ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phong cách</label>
                        <input
                            type="text"
                            name="phongcach"
                            class="form-control"
                            value="{{ $product->thongso->phongcach ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tính năng</label>
                        <input
                            type="text"
                            name="tinhnang"
                            class="form-control"
                            value="{{ $product->thongso->tinhnang ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Loại máy</label>
                        <input
                            type="text"
                            name="loaimay"
                            class="form-control"
                            value="{{ $product->thongso->loaimay ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Màu sắc</label>
                        <input
                            type="text"
                            name="mausac"
                            class="form-control"
                            value="{{ $product->thongso->mausac ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Chất liệu dây</label>
                        <input
                            type="text"
                            name="chatlieuday"
                            class="form-control"
                            value="{{ $product->thongso->chatlieuday ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Độ chịu nước</label>
                        <input
                            type="text"
                            name="dochiunuoc"
                            class="form-control"
                            value="{{ $product->thongso->dochiunuoc ?? '' }}">
                    </div>

                </div>

            </div>

        </div>

        <!-- Ảnh mô tả -->
        <div class="card shadow mb-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Ảnh mô tả hiện có
                </h5>
            </div>

            <div class="card-body">

                <div class="row">

                    @foreach($product->images as $image)

                        <div class="col-md-2 mb-3">

                            <img
                                src="{{ asset('uploadssp/'.$image->hinhanhmota) }}"
                                class="img-fluid img-thumbnail">

                        </div>

                    @endforeach

                </div>

                <hr>

                <label>
                    Thêm ảnh mô tả mới
                </label>

                <input
                    type="file"
                    name="hinhanhmota[]"
                    class="form-control"
                    multiple>

            </div>

        </div>

        <button
            type="submit"
            class="btn btn-success">

            Cập nhật

        </button>

        <a
            href="{{ route('admin.product.index') }}"
            class="btn btn-secondary">

            Quay lại

        </a>

    </form>

</div>

@endsection