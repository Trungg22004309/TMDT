@extends('layouts.app')

@section('title','Lịch sử đơn hàng - TCLOCK')

@section('content')
<style>
/* giữ nguyên CSS từ file cũ */
.history-container { max-width: 1000px; margin: 40px auto; padding: 20px; font-family: 'Roboto', sans-serif; }
.history-title { font-size: 26px; font-weight: bold; margin-bottom: 30px; text-transform: uppercase; color: #333; border-bottom: 2px solid #f7c873; padding-bottom: 10px; display: inline-block; }
.order-card { background: #fff; border: 1px solid #eee; border-radius: 10px; margin-bottom: 30px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
.order-header { display: flex; justify-content: space-between; border-bottom: 1px dashed #ddd; padding-bottom: 15px; margin-bottom: 25px; }
.order-id { font-size: 16px; font-weight: bold; color: #005A9E; }
.order-date { color: #888; font-size: 14px; }
.track-order { display: flex; justify-content: space-between; position: relative; margin-bottom: 30px; padding: 0 40px; }
.track-order::before { content: ''; position: absolute; top: 20px; left: 50px; right: 50px; height: 4px; background: #eee; z-index: 1; }
.track-progress { position: absolute; top: 20px; left: 50px; height: 4px; background: #28a745; z-index: 2; transition: width 0.5s ease; }
.step { text-align: center; position: relative; z-index: 3; width: 100px; }
.icon-wrap { width: 45px; height: 45px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 20px; color: #aaa; transition: 0.3s; border: 3px solid #fff; }
.step.active .icon-wrap { background: #28a745; color: #fff; box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.2); }
.step.cancel .icon-wrap { background: #dc3545; color: #fff; }
.step-text { font-size: 13px; font-weight: bold; color: #777; }
.step.active .step-text { color: #28a745; }
.step.cancel .step-text { color: #dc3545; }
.order-items { margin-top: 20px; }
.item-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f9f9f9; }
.item-info { display: flex; gap: 15px; align-items: center; }
.item-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #eee; }
.item-name { font-size: 15px; font-weight: bold; color: #444; }
.item-qty { color: #888; font-size: 14px; }
.item-price { font-weight: bold; color: #d9534f; }
.order-footer { display: flex; justify-content: flex-end; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; }
.total-price { font-size: 20px; font-weight: bold; color: #d9534f; margin-left: 15px; }
.btn-cancel-order { background-color: #dc3545; color: white; border: none; padding: 8px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 14px; transition: 0.3s; margin-right: 20px; }
.btn-cancel-order:hover { background-color: #c82333; }
</style>

<div class="history-container">
    <div class="history-title"><i class="fa fa-history"></i> Lịch sử đơn hàng của bạn</div>

    @if(session('success'))
        <div style="color:green;text-align:center;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="color:red;text-align:center;">{{ $errors->first() }}</div>
    @endif

    @forelse($orders as $order)
        @php
            $progress_width = '0%';
            if ($order->trangthai == 1) $progress_width = '50%';
            if ($order->trangthai == 2) $progress_width = '100%';
        @endphp

        <div class="order-card">
            <div class="order-header">
                <span class="order-id">Mã đơn: #TCLOCK-{{ $order->id }}</span>
                <span class="order-date">Ngày đặt: {{ \Carbon\Carbon::parse($order->ngaydat)->format('d/m/Y H:i') }}</span>
            </div>

            @if($order->trangthai != 3)
                <div class="track-order">
                    <div class="track-progress" style="width: {{ $progress_width }}"></div>
                    <div class="step {{ $order->trangthai >= 0 ? 'active' : '' }}">
                        <div class="icon-wrap"><i class="fa fa-clipboard-list"></i></div>
                        <div class="step-text">Chờ xác nhận</div>
                    </div>
                    <div class="step {{ $order->trangthai >= 1 ? 'active' : '' }}">
                        <div class="icon-wrap"><i class="fa fa-truck-fast"></i></div>
                        <div class="step-text">Đang giao hàng</div>
                    </div>
                    <div class="step {{ $order->trangthai == 2 ? 'active' : '' }}">
                        <div class="icon-wrap"><i class="fa fa-check-circle"></i></div>
                        <div class="step-text">Thành công</div>
                    </div>
                </div>
            @else
                <div class="track-order" style="justify-content: center;">
                    <div class="step cancel">
                        <div class="icon-wrap"><i class="fa fa-times-circle"></i></div>
                        <div class="step-text" style="font-size:16px;">Đơn hàng đã bị hủy</div>
                    </div>
                </div>
            @endif

            <div class="order-items">
                @foreach(\App\Models\OrderDetail::where('donhang_id',$order->id)->join('tbl_sanpham','tbl_chitietdonhang.product_id','=','tbl_sanpham.id_sanpham')->get() as $chitiet)
                    <div class="item-row">
                        <div class="item-info">
                            <img src="{{ asset('uploadssp/'.$chitiet->hinhanh) }}" class="item-img">
                            <div>
                                <div class="item-name">{{ $chitiet->tensanpham }}</div>
                                <div class="item-qty">x{{ $chitiet->soluong }}</div>
                            </div>
                        </div>
                        <div class="item-price">{{ number_format($chitiet->giaban,0,',','.') }}₫</div>
                    </div>
                @endforeach
            </div>

            <div class="order-footer">
                @if($order->trangthai == 0)
                    <form method="POST" action="{{ route('orders.cancel') }}" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không? Số tiền (nếu thanh toán online) sẽ được xử lý hoàn lại sau 3-5 ngày.');">
                        @csrf
                        <input type="hidden" name="id_donhang" value="{{ $order->id }}">
                        <button type="submit" name="huydonhang" class="btn-cancel-order"><i class="fa fa-ban"></i> Hủy đơn hàng</button>
                    </form>
                @endif

                <span style="font-size: 16px; color:#555;">Tổng thanh toán:</span>
                <span class="total-price">{{ number_format($order->tongtien,0,',','.') }}₫</span>
            </div>
        </div>
    @empty
        <div style='text-align:center; padding: 50px; background:#fff; border-radius:10px;'>Bạn chưa có đơn hàng nào!</div>
    @endforelse
</div>
@endsection
