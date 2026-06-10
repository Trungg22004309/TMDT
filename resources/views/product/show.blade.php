@extends('layouts.app')
<style>
    .review-section {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        font-family: 'Roboto', sans-serif;
    }

    .review-title-main {
        font-size: 24px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
        color: #333;
        text-transform: uppercase;
    }

    .review-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid #eee;
    }

    /* Hệ thống sao */
    .rating-box {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    .rating-box input {
        display: none;
    }

    .rating-box label {
        font-size: 35px;
        color: #ddd;
        cursor: pointer;
        transition: 0.2s;
        margin-right: 5px;
    }

    .rating-box input:checked~label,
    .rating-box label:hover,
    .rating-box label:hover~label {
        color: #f7c873;
    }

    /* Form bình luận */
    .comment-form {
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 2px dashed #eee;
    }

    .comment-form h4 {
        margin-bottom: 15px;
        color: #555;
    }

    .comment-form textarea {
        width: 100%;
        height: 120px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        resize: vertical;
        outline: none;
        font-family: inherit;
        font-size: 15px;
    }

    .comment-form textarea:focus {
        border-color: #f7c873;
        box-shadow: 0 0 5px rgba(247, 200, 115, 0.3);
    }

    .btn-submit-review {
        background: #2c2a27;
        color: #f7c873;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .btn-submit-review:hover {
        background: #f7c873;
        color: #2c2a27;
    }

    /* Danh sách bình luận */
    .comment-item {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }

    .comment-item:last-child {
        border-bottom: none;
    }

    .comment-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .comment-avatar {
        width: 40px;
        height: 40px;
        background: #f7c873;
        color: #2c2a27;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
        margin-right: 15px;
    }

    .comment-user-info {
        flex: 1;
    }

    .comment-name {
        font-weight: bold;
        color: #333;
        font-size: 16px;
    }

    .comment-date {
        font-size: 13px;
        color: #888;
        display: block;
        margin-top: 3px;
    }

    .comment-stars {
        color: #f7c873;
        font-size: 16px;
    }

    .comment-text {
        color: #555;
        line-height: 1.6;
        font-size: 15px;
        margin-left: 55px;
        background: #f9f9f9;
        padding: 15px;
        border-radius: 8px;
    }

    .no-reviews {
        text-align: center;
        color: #888;
        padding: 30px 0;
        font-style: italic;
    }

    /* ===== CSS CHO KHU VỰC SỐ LƯỢNG & 2 NÚT MUA HÀNG ===== */
    .quantity-area {
        margin: 20px 0;
    }

    .stock-info {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .qty-btn {
        width: 35px;
        height: 35px;
        font-size: 20px;
        background: #f9f9f9;
        border: 1px solid #ccc;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: 0.2s;
        border-radius: 4px;
    }

    .qty-btn:hover {
        background: #e0e0e0;
    }

    .qty-input {
        width: 60px;
        height: 35px;
        text-align: center;
        border: 1px solid #ccc;
        margin: 0 5px;
        font-size: 16px;
        font-weight: bold;
        outline: none;
        border-radius: 4px;
        pointer-events: none;
    }

    .btn-disabled {
        background: #ccc !important;
        cursor: not-allowed !important;
        color: #666 !important;
        border-color: #ccc !important;
    }

    /* Thiết lập layout 2 nút nằm ngang bằng nhau */
    .action-buttons {
        display: flex;
        gap: 12px;
        width: 100%;
        margin-top: 15px;
    }

    .btn-add-cart {
        flex: 1;
        background: #fff;
        color: #2c2a27;
        border: 2px solid #2c2a27;
        padding: 14px 0;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 5px;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .btn-add-cart:hover {
        background: #f2f2f2;
    }

    .btn-buy-now {
        flex: 1;
        background: #f7c873;
        color: #2c2a27;
        border: 2px solid #f7c873;
        padding: 14px 0;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 5px;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .btn-buy-now:hover {
        background: #c99e61;
        border-color: #c99e61;
        color: #fff;
    }
</style>
@section('content')
    <div class="breadcrumb">
        <a href="{{ url('/') }}">Home</a> /
        <a href="#">Thương hiệu</a> /
        <a href="#">{{ $product->brand->tenthuonghieu }}</a> /
        <span>{{ $product->tensanpham }}</span>
    </div>

    <div class="product-container">
        <div class="left">
            <div class="vertical-slider-container" id="sliderContainer">
                <div class="vertical-slider" id="slider">
                    <img src="{{ asset('uploadssp/' . $product->hinhanh) }}">
                    @foreach($product->images as $img)
                        <img src="{{ asset('uploadssp/' . $img->hinhanhmota) }}">
                    @endforeach
                </div>
            </div>

            <div class="thumbnail-list">
                <img src="{{ asset('uploadssp/' . $product->hinhanh) }}" class="thumbnail active" data-index="0">
                @foreach($product->images as $img)
                    <img src="{{ asset('uploadssp/' . $img->hinhanhmota) }}" class="thumbnail" data-index="{{ $loop->index + 1 }}">
                @endforeach
            </div>
        </div>

        <div class="right">
            <h1>{{ $product->tensanpham }}</h1>
            <p class="msp"><strong>MSP:</strong> {{ $product->masanpham }}</p>
            <p class="price-new">{{ number_format($product->giasanpham, 0, ',', '.') }} đ</p>

            <div class="quantity-area">
                @if($product->soluong > 0)
                    <p class="stock-info">Số lượng: {{ $product->soluong }}</p>
                    <form method="POST" action="{{ route('cart.add', $product->id_sanpham) }}">
                        @csrf
                        <div class="quantity-selector">
                            <button type="button" class="qty-btn" onclick="giamSoLuong()">-</button>
                            <input type="text" name="soluong" id="soluong_input" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="tangSoLuong({{ $product->soluong }})">+</button>
                        </div>
                        <div class="action-buttons">
                            <button type="submit" name="action_type" value="add_cart" class="btn-add-cart">Thêm Giỏ
                                Hàng</button>
                            <button type="submit" name="action_type" value="buy_now" class="btn-buy-now">Mua Ngay</button>
                        </div>
                    </form>
                @else
                    <p class="stock-info" style="color:red;">Sản phẩm đã hết hàng</p>
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn btn-disabled">-</button>
                        <input type="text" class="qty-input btn-disabled" value="0" readonly>
                        <button type="button" class="qty-btn btn-disabled">+</button>
                    </div>
                    <div class="action-buttons">
                        <button type="button" class="btn-buy-now btn-disabled" style="width:100%;">TẠM THỜI HẾT HÀNG</button>
                    </div>
                @endif
            </div>

            <div class="support">
                <h3>Quý khách cần hỗ trợ?</h3>
                <ul>
                    <li>✔ 100% sản phẩm chính hãng</li>
                    <li>✔ Vận chuyển miễn phí toàn quốc</li>
                    <li>✔ Thanh toán sau khi nhận hàng</li>
                    <li>✔ Bảo hành 5 năm tại Công ty</li>
                    <li>✔ Bảo hành 2 năm chính hãng toàn cầu</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function tangSoLuong(maxStock) {
            var input = document.getElementById('soluong_input');
            var currentVal = parseInt(input.value);
            if (currentVal < maxStock) {
                input.value = currentVal + 1;
            } else {
                alert('Rất tiếc, trong kho chỉ còn ' + maxStock + ' sản phẩm!');
            }
        }
        function giamSoLuong() {
            var input = document.getElementById('soluong_input');
            var currentVal = parseInt(input.value);
            if (currentVal > 1) {
                input.value = currentVal - 1;
            }
        }
    </script>

    <section class="specs-section">
        <h2 class="specs-title">THÔNG SỐ</h2>
        <div class="specs-container">
            <div class="specs-column">
                <div class="spec-row"><span class="label">Thương hiệu</span><span class="colon">:</span><span
                        class="value">{{ $product->brand->tenthuonghieu }}</span></div>
                <div class="spec-row"><span class="label">Giới tính</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->gioitinh }}</span></div>
                <div class="spec-row"><span class="label">Đường kính</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->duongkinh }}</span></div>
                <div class="spec-row"><span class="label">Phong cách</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->phongcach }}</span></div>
                <div class="spec-row"><span class="label">Tính năng</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->tinhnang }}</span></div>
            </div>
            <div class="specs-column">
                <div class="spec-row"><span class="label">Mã sản phẩm</span><span class="colon">:</span><span
                        class="value">{{ $product->masanpham }}</span></div>
                <div class="spec-row"><span class="label">Loại máy</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->loaimay }}</span></div>
                <div class="spec-row"><span class="label">Màu sắc</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->mausac }}</span></div>
                <div class="spec-row"><span class="label">Chất liệu dây</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->chatlieuday }}</span></div>
                <div class="spec-row"><span class="label">Độ chịu nước</span><span class="colon">:</span><span
                        class="value">{{ $product->thongso->dochiunuoc }}</span></div>
            </div>
        </div>
    </section>

    <section class="review-section">
        <h2 class="review-title-main">ĐÁNH GIÁ SẢN PHẨM</h2>
        <div class="review-container">
            <div class="comment-form">
                <h4>Viết đánh giá của bạn</h4>
                <form method="POST" action="{{ route('review.store', $product->id_sanpham) }}">
                    @csrf
                    <div class="rating-box">
                        <input type="radio" id="star5" name="rating" value="5" checked /><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1">★</label>
                    </div>
                    <textarea name="noidung" placeholder="Sản phẩm này như thế nào?..." required></textarea>
                    @auth
                        <button type="submit" class="btn-submit-review">Gửi đánh giá</button>
                    @else
                        <button type="button" class="btn-submit-review"
                            onclick="window.location.href='{{ route('login') }}'">Đăng nhập để đánh giá</button>
                    @endauth
                </form>
            </div>
            <div class="comment-list">
                @forelse($reviews as $review)
                    <div class="comment-item">
                        <div class="comment-header">
                            <div class="comment-avatar">
                                {{ strtoupper(mb_substr(trim($review->user->tenkhachhang), 0, 1, 'UTF-8')) }}</div>
                            <div class="comment-user-info">
                                <div class="comment-name">{{ $review->user->tenkhachhang }}</div>
                                <div class="comment-date">{{ $review->ngaydanhgia->format('d/m/Y H:i') }}</div>
                            </div>
                            <div class="comment-stars">
                                @for($i = 0; $i < $review->sosao; $i++) ★ @endfor
                                @for($i = 0; $i < 5 - $review->sosao; $i++) ☆ @endfor
                            </div>
                        </div>
                        <div class="comment-text">{{ $review->noidung }}</div>
                    </div>
                @empty
                    <div class="no-reviews">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên nhận xét!</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="related-products">
        <h2>SẢN PHẨM TƯƠNG TỰ</h2>
        <div class="products-list">
            @foreach($related as $item)
                <div class="product-card">
                    <a href="{{ route('product.show', $item->id_sanpham) }}">
                        <img src="{{ asset('uploadssp/' . $item->hinhanh) }}" alt="{{ $item->tensanpham }}">
                    </a>
                    <p class="msp">MSP: {{ $item->masanpham }}</p>
                    <p class="name">{{ $item->tensanpham }}</p>
                    <p class="price">{{ number_format($item->giasanpham, 0, ',', '.') }} đ</p>
                </div>
            @endforeach
        </div>
    </section>
    <script>
const slider = document.getElementById("slider");
const thumbnails = document.querySelectorAll(".thumbnail");
let currentSlide = 0;
const totalSlides = thumbnails.length;
let isScrolling = false;
const slideHeight = 400;

function updateSlide(index) {
  slider.style.transform = `translateY(-${index * slideHeight}px)`;
  thumbnails.forEach(thumb => thumb.classList.remove("active"));
  thumbnails[index].classList.add("active");
}

// Chặn cuộn liên tục bằng cooldown
document.getElementById("sliderContainer").addEventListener("wheel", (e) => {
  e.preventDefault();
  if (isScrolling) return;

  if (e.deltaY > 0 && currentSlide < totalSlides - 1) {
    currentSlide++;
  } else if (e.deltaY < 0 && currentSlide > 0) {
    currentSlide--;
  } else {
    return;
  }

  updateSlide(currentSlide);
  isScrolling = true;

  setTimeout(() => {
    isScrolling = false;
  }, 300); // cooldown 300ms
}, { passive: false });

thumbnails.forEach(thumb => {
  thumb.addEventListener("click", () => {
    currentSlide = parseInt(thumb.dataset.index);
    updateSlide(currentSlide);
  });
});

        </script>
@endsection