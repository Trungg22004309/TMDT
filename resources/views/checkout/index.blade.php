@extends('layouts.app')
<style>
    /* CSS cho số lượng và bảng */
    .quantity-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn {
        padding: 4px 10px;
        font-size: 16px;
        border: 1px solid #ccc;
        background-color: #f4f4f4;
        cursor: pointer;
        border-radius: 4px;
        margin: 0 5px;
        transition: all 0.2s;
    }

    .qty-btn:hover {
        background-color: #007BFF;
        color: white;
        border-color: #007BFF;
    }

    .qty-input {
        width: 40px;
        text-align: center;
        border: none;
        background: transparent;
        font-weight: bold;
        pointer-events: none;
    }

    .btn-xoa {
        background-color: #ff4d4f;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.2s;
    }

    .btn-xoa:hover {
        background-color: #e60000;
    }

    /* CSS MỚI: Phần Checkout Tùy chọn */
    .checkout-options-container {
        display: flex;
        gap: 30px;
        margin-top: 30px;
        align-items: flex-start;
    }

    .checkout-left {
        flex: 2;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .checkout-right {
        flex: 1;
        background: #f9f9f9;
        padding: 25px;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .option-box {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
    }

    .option-box h3 {
        margin-bottom: 15px;
        font-size: 18px;
        color: #333;
        border-bottom: 2px solid #f7c873;
        padding-bottom: 10px;
        display: inline-block;
    }

    .radio-group label {
        display: block;
        padding: 10px;
        border: 1px solid #eee;
        border-radius: 5px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: 0.2s;
    }

    .radio-group label:hover {
        background: #fdfbf7;
        border-color: #f7c873;
    }

    .radio-group input {
        margin-right: 10px;
        accent-color: #f7c873;
    }

    /* Khuyến mãi */
    .promo-input-group {
        display: flex;
        gap: 10px;
    }

    .promo-input-group input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        outline: none;
    }

    .promo-input-group button {
        padding: 10px 20px;
        background: #2c2a27;
        color: #f7c873;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    .promo-input-group button:hover {
        background: #f7c873;
        color: #2c2a27;
    }

    /* Tổng kết */
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 15px;
        color: #555;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid #ddd;
        font-size: 18px;
        font-weight: bold;
        color: #d9534f;
    }

    .btn-submit-order {
        width: 100%;
        padding: 15px;
        background: #f7c873;
        color: #2c2a27;
        font-size: 18px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 20px;
        text-transform: uppercase;
        transition: 0.3s;
    }

    .btn-submit-order:hover {
        background: #c99e61;
        color: #fff;
    }

    .thanhtoan-container {
        max-width: 900px;
        margin: 30px auto;
        background: #fff;
        border: 1px solid #ddd;
        padding: 20px 30px;
        border-radius: 8px;
        font-family: 'Segoe UI', sans-serif;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .thanhtoan-header {
        border-bottom: 2px solid #eee;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }

    .thanhtoan-header h2 {
        font-size: 24px;
        color: #333;
    }

    .user-info {
        background: #f9f9f9;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 6px;
        border-left: 4px solid #4CAF50;
    }

    .user-info p {
        margin: 5px 0;
        color: #333;
    }

    .product-list {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }

    .product-list th,
    .product-list td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    .product-list th {
        background: #f1f1f1;
    }

    .product-img {
        width: 60px;
        height: auto;
        object-fit: contain;
        border-radius: 4px;
    }

    .total-amount {
        text-align: right;
        font-size: 20px;
        color: #2E7D32;
        font-weight: bold;
    }

    .btn-submit {
        background: #4CAF50;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #43a047;
    }

    #btn-edit-address {
        margin-left: 10px;
        padding: 5px 10px;
        background: #e0f2f1;
        color: #00796b;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
    }

    #btn-edit-address:hover {
        background: #b2dfdb;
    }

    .flash-message {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #27ae60;
        color: #fff;
        padding: 10px 20px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        font-weight: bold;
        animation: fadeOut 3s forwards;
    }

    .flash-message2 {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: red;
        color: #000;
        padding: 10px 20px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        font-weight: bold;
        animation: fadeOut 3s forwards;
    }

    @keyframes fadeOut {
        0% {
            opacity: 1;
        }

        80% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            display: none;
        }
    }
    .btn-edit-address {
  background: none;
  border: none;
  color: #007BFF;
  cursor: pointer;
  font-size: 14px;
}

.address-input {
  width: 70%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.btn-save-address {
  padding: 8px 15px;
  background: #2c2a27;
  color: #f7c873;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

</style>

@section('content')
    <div class="thanhtoan-container">
        <div class="thanhtoan-header">
            <h2>Thanh Toán Đơn Hàng</h2>
        </div>

        <div class="user-info">
    <p><strong>Người nhận:</strong> {{ $user->tenkhachhang }}</p>
    <p><strong>Điện thoại:</strong> {{ $user->dienthoai }}</p>
    <p>
        <strong>Địa chỉ:</strong>
        <span id="current-address">{{ $user->diachi }}</span>
        <button type="button" id="btn-edit-address" class="btn-edit-address">📝 Thay đổi</button>
    </p>

    <form id="address-form" action="{{ route('checkout.updateAddress') }}" method="POST" style="display:none; margin-top:10px;">
        @csrf
        <input type="text" name="new_address" placeholder="Nhập địa chỉ mới..." required class="address-input">
        <button type="submit" class="btn-save-address">Lưu</button>
    </form>
</div>

        <table class="product-list">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @php $tongtien = 0; @endphp
                @foreach($cart->items as $item)
                    @php $thanhtien = $item->quantity * $item->product->giasanpham;
                    $tongtien += $thanhtien; @endphp
                    <tr>
                        <td><img src="{{ asset('uploadssp/' . $item->product->hinhanh) }}" class="product-img"></td>
                        <td>{{ $item->product->tensanpham }}</td>
                        <td>{{ number_format($item->product->giasanpham, 0, ',', '.') }}₫</td>
                        <td>
                            <form method="POST" action="{{ route('checkout.updateQuantity') }}" class="quantity-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                <div class="quantity-wrapper">
                                    <button type="submit" name="action" value="decrease" class="qty-btn">-</button>
                                    <input type="text" value="{{ $item->quantity }}" readonly class="qty-input">
                                    <button type="submit" name="action" value="increase" class="qty-btn">+</button>
                                </div>
                            </form>
                        </td>
                        <td style="font-weight:bold; color:#d9534f;">{{ number_format($thanhtien, 0, ',', '.') }}₫</td>
                        <td>
                            <form method="POST" action="{{ route('checkout.removeItem') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                <button type="submit" class="btn-xoa">Xoá</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form method="POST" action="{{ route('checkout.confirmOrder') }}" id="mainCheckoutForm">
            @csrf
            <div class="checkout-options-container">
                <div class="checkout-left">
                    <div class="option-box">
                        <h3>Mã khuyến mãi</h3>
                        <div class="promo-input-group">
                            <input type="text" name="promo_code" placeholder="Nhập mã giảm giá">
                            <button type="submit" formaction="{{ route('checkout.applyPromo') }}">Áp dụng</button>
                        </div>
                    </div>

                    <div class="option-box">
                        <h3>Hình thức giao hàng</h3>
                        <div class="radio-group">
                            <label><input type="radio" name="shipping_fee" value="0" checked> Tiêu chuẩn (Miễn phí)</label>
                            <label><input type="radio" name="shipping_fee" value="50000"> Hỏa tốc (50.000₫)</label>
                        </div>
                    </div>

                    <div class="option-box">
                        <h3>Hình thức thanh toán</h3>
                        <div class="radio-group">
                            <label><input type="radio" name="payment_method" value="COD" checked>Thanh toán khi nhận hàng (COD)</label>
                            <label><input type="radio" name="payment_method" value="Online">Thanh toán Online (VNPay / MoMo / Chuyển khoản ngân hàng)</label>
                        </div>
                    </div>
                </div>

                <div class="checkout-right">
                    <h3 style="margin-bottom:20px; font-size:20px; color:#333;">Đơn hàng của bạn</h3>
                    <div class="summary-row"><span>Tạm tính:</span><span>{{ number_format($tongtien, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="summary-row" style="color:#28a745;"><span>Khuyến
                            mãi:</span><span>-{{ number_format(session('discount', 0), 0, ',', '.') }}₫</span></div>
                    <div class="summary-row"><span>Phí vận
                            chuyển:</span><span>{{ number_format(session('shipping_fee', 0), 0, ',', '.') }}₫</span></div>
                    <div class="summary-total"><span>Tổng thanh
                            toán:</span><span>{{ number_format($tongtien + session('shipping_fee', 0) - session('discount', 0), 0, ',', '.') }}₫</span>
                    </div>

                    <input type="hidden" name="tongtien" value="{{ $tongtien }}">
                    <input type="hidden" name="shipping_fee" value="{{ session('shipping_fee', 0) }}">
                    <input type="hidden" name="discount" value="{{ session('discount', 0) }}">
                    <button type="submit" class="btn-submit-order">ĐẶT HÀNG NGAY</button>
                </div>
            </div>
        </form>
    </div>
    <script>
document.addEventListener("DOMContentLoaded", function() {
    const btnEdit = document.getElementById("btn-edit-address");
    const form = document.getElementById("address-form");

    if(btnEdit && form){
        btnEdit.addEventListener("click", function(){
            form.style.display = "block";   // hiện form
            btnEdit.style.display = "none"; // ẩn nút Thay đổi
        });
    }
});
</script>
@endsection