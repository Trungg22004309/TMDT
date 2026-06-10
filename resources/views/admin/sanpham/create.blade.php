@extends('admin.layouts.master')

@section('title','Thêm sản phẩm')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Thêm sản phẩm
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
        action="{{ route('admin.product.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="card shadow mb-4">

            <div class="card-header">
                <h5 class="mb-0">Thông tin sản phẩm</h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Mã sản phẩm</label>
                        <input type="text"
                               name="masanpham"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tên sản phẩm</label>
                        <input type="text"
                               name="tensanpham"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Danh mục</label>
                        <select name="id_danhmuc"
                                class="form-control"
                                required>

                            @foreach($categories as $cat)
                                <option value="{{ $cat->id_danhmuc }}">
                                    {{ $cat->tendanhmuc }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Thương hiệu</label>
                        <select name="id_thuonghieu"
                                class="form-control"
                                required>

                            @foreach($brands as $brand)
                                <option value="{{ $brand->id_thuonghieu }}">
                                    {{ $brand->tenthuonghieu }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Giá sản phẩm</label>
                        <input type="number"
                               name="giasanpham"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Số lượng</label>
                        <input type="number"
                               name="soluong"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ảnh đại diện</label>
                        <input type="file"
                               name="hinhanh"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Trạng thái</label>

                        <select name="tinhtrang"
                                class="form-control">

                            <option value="1">
                                Hiển thị
                            </option>

                            <option value="0">
                                Ẩn
                            </option>

                        </select>
                    </div>

                </div>

            </div>

        </div>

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
                        <input type="text"
                               name="gioitinh"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Đường kính</label>
                        <input type="text"
                               name="duongkinh"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phong cách</label>
                        <input type="text"
                               name="phongcach"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tính năng</label>
                        <input type="text"
                               name="tinhnang"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Loại máy</label>
                        <input type="text"
                               name="loaimay"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Màu sắc</label>
                        <input type="text"
                               name="mausac"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Chất liệu dây</label>
                        <input type="text"
                               name="chatlieuday"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Độ chịu nước</label>
                        <input type="text"
                               name="dochiunuoc"
                               class="form-control">
                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow mb-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Ảnh mô tả sản phẩm
                </h5>
            </div>

            <div class="card-body">

                <input type="file"
                       name="hinhanhmota[]"
                       class="form-control"
                       multiple>

                <small class="text-muted">
                    Có thể chọn nhiều ảnh.
                </small>

            </div>

        </div>

        <button type="submit"
                class="btn btn-success">

            Lưu sản phẩm

        </button>

        <a href="{{ route('admin.product.index') }}"
           class="btn btn-secondary">

            Quay lại

        </a>

    </form>

</div>

@endsection