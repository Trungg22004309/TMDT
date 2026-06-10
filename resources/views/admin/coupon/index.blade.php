@extends('admin.layouts.master')

@section('title','Mã giảm giá')

@section('content')

<h1 class="h3 mb-4">Quản lý mã giảm giá</h1>

<a href="{{ route('admin.coupon.create') }}"
   class="btn btn-primary mb-3">
    + Thêm mã
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>STT</th>
            <th>Mã</th>
            <th>Loại</th>
            <th>Mức giảm</th>
            <th>Số lượng</th>
            <th>Hết hạn</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>
    @foreach($coupons as $coupon)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $coupon->magiamgia }}</td>

            <td>
                {{ $coupon->loaigiam == 'phan_tram'
                    ? 'Phần trăm'
                    : 'Tiền mặt' }}
            </td>

            <td>
                @if($coupon->loaigiam == 'phan_tram')
                    {{ $coupon->mucgiam }}%
                @else
                    {{ number_format($coupon->mucgiam) }}đ
                @endif
            </td>

            <td>{{ $coupon->soluong }}</td>

            <td>{{ $coupon->ngayhethan }}</td>

            <td>
                @if($coupon->tinhtrang)
                    <span class="badge badge-success">
                        Kích hoạt
                    </span>
                @else
                    <span class="badge badge-danger">
                        Vô hiệu
                    </span>
                @endif
            </td>

            <td>
                <a href="{{ route('admin.coupon.edit',$coupon->id_magiamgia) }}"
                   class="btn btn-warning btn-sm">
                    Sửa
                </a>

                <form method="POST"
                      action="{{ route('admin.coupon.toggle-status',$coupon->id_magiamgia) }}"
                      style="display:inline">
                    @csrf

                    @if($coupon->tinhtrang)
                        <button class="btn btn-danger btn-sm">
                            Vô hiệu hóa
                        </button>
                    @else
                        <button class="btn btn-success btn-sm">
                            Kích hoạt
                        </button>
                    @endif
                </form>
            </td>

        </tr>
    @endforeach
    </tbody>

</table>

@endsection