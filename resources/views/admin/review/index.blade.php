@extends('admin.layouts.master')

@section('title','Quản lý bình luận')

@section('content')

<h1 class="h3 mb-4">
    Quản lý bình luận
</h1>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sản phẩm</th>
            <th>Người dùng</th>
            <th>Số sao</th>
            <th>Nội dung</th>
            <th>Ngày đánh giá</th>
            <th>Trạng thái</th>
            <th width="200">Hành động</th>
        </tr>
    </thead>

    <tbody>

        @foreach($reviews as $review)

        <tr>

            <td>{{ $review->id_danhgia }}</td>

            <td>{{ $review->product->tensanpham ?? '' }}</td>

            <td>{{ $review->user->tenkhachhang ?? '' }}</td>

            <td>
                ⭐ {{ $review->sosao }}
            </td>

            <td>
                {{ $review->noidung }}
            </td>

            <td>
                {{ $review->ngaydanhgia }}
            </td>

            <td>
                @if($review->trangthai)
                    <span class="badge badge-success">
                        Đã duyệt
                    </span>
                @else
                    <span class="badge badge-warning">
                        Chờ duyệt
                    </span>
                @endif
            </td>

            <td>

                @if(!$review->trangthai)
                <form action="{{ route('admin.review.approve',$review->id_danhgia) }}"
                      method="POST"
                      style="display:inline-block">
                    @csrf
                    <button class="btn btn-success btn-sm">
                        Duyệt
                    </button>
                </form>
                @endif

                <form action="{{ route('admin.review.destroy',$review->id_danhgia) }}"
                      method="POST"
                      style="display:inline-block">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Xóa bình luận này?')">
                        Xóa
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>
</table>

@endsection