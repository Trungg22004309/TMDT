<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>{{ config('app.name', 'TCLOCK') }}</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('js/app.js') }}">
  <link rel="stylesheet" href="{{ asset('js/cart.js') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
</head>

<body>


<header class="header">
    <div class="header-top">
      <div class="location">THÀNH PHỐ VĨNH LONG</div>
      <div class="hotline">SĐT: 0704832384</div>
    </div>
    <div class="header-middle">
      <div class="logo">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo5.png') }}" /></a>
      </div>
      <div class="icon-right">
        <a href="{{ route('search.index') }}"><i class="fa fa-search"></i></a>
        <li><a href="#" id="open-cart"><i class="fa fa-shopping-cart"></i></a></li>

        @auth
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="fa fa-sign-out"></i></button>
          </form>
          {{-- Link lịch sử đơn hàng --}}
          <a href="{{ route('orders.history') }}"><i class="fa fa-list"></i></a>
        @else
          <a href="{{ route('login') }}"><i class="fa fa-user"></i></a>
        @endauth
      </div>
    </div>
  </header>


  @include('cart.sidebar')
  <nav class="header-bottom">
    <ul class="menu">
      <li><a href="{{ url('/') }}">TRANG CHỦ</a></li>
      <li class="brand-menu">
  <a href="#">THƯƠNG HIỆU</a>
  <ul class="brand-dropdown">
    @foreach($categories as $cat)
      @if(!in_array($cat->id_danhmuc, [8,9,11])) {{-- bỏ 3 danh mục đã có trên header --}}
        <li>
          <a href="{{ route('frontend.category.show', $cat->id_danhmuc) }}">
            {{ $cat->tendanhmuc }}
          </a>
        </li>
      @endif
    @endforeach
  </ul>
</li>
<li><a href="{{ route('frontend.category.show', 11) }}">ĐỒNG HỒ NAM</a></li>
<li><a href="{{ route('frontend.category.show', 8) }}">ĐỒNG HỒ NỮ</a></li>
<li><a href="{{ route('frontend.category.show', 9) }}">APPLEWATCH</a></li>

  </nav>

  <main>
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="footer-top">
      <div class="footer-column">
        <h4>TRỢ GIÚP KHÁCH HÀNG</h4>
        <ul>
          <li><a href="#">Về chúng tôi</a></li>
          <li><a href="#">Chính sách bảo mật</a></li>
          <li><a href="#">Chính sách Cookie</a></li>
          <li><a href="#">Chính sách bán hàng</a></li>
          <li><a href="#">Chính sách hậu mãi</a></li>
          <li><a href="#">Chính sách vận chuyển</a></li>
          <li><a href="#">Chính sách hoàn tiền</a></li>
          <li><a href="#">Bảo hành & sửa chữa đồng hồ</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>LIÊN KẾT WEBSITE</h4>
        <ul>
          <li><a href="#">Thương hiệu</a></li>
          <li><a href="#">Đồng hồ Nam</a></li>
          <li><a href="#">Đồng hồ Nữ</a></li>
          <li><a href="#">Đồng hồ cặp đôi</a></li>
          <li><a href="#">Sale</a></li>
          <li><a href="#">Đồng hồ Thụy Sỹ</a></li>
          <li><a href="#">Limited Edition</a></li>
          <li><a href="#">Sự kiện</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>TỔNG ĐÀI</h4>
        <p>Tư vấn mua hàng:</p>
        <p class="phone">0704832384</p>
      </div>

      <div class="footer-column">
        <h4>KẾT NỐI NGAY</h4>
        <div class="social-icons">
          <a href="#"><i class="fa fa-facebook-f"></i></a>
          <a href="#"><i class="fa fa-tiktok"></i></a>
          <a href="#"><i class="fa fa-youtube"></i></a>
          <a href="#"><i class="fa fa-instagram"></i></a>
        </div>
      </div>
    </div>

    <hr>

    <div class="footer-bottom">
      <p>
        <i class="fas fa-map-marker-alt"></i> THÀNH PHỐ VĨNH LONG – Điện thoại:
        <span class="phone">0704832384</span>
      </p>
      <p>&copy; {{ date('Y') }} TCLOCK – Vĩnh Long</p>
    </div>
  </footer>
  <script>
document.addEventListener('DOMContentLoaded', function(){
  const openCart = document.getElementById('open-cart');
  const closeCart = document.getElementById('close-cart');
  const cartSidebar = document.getElementById('cart-sidebar');

  if(openCart && closeCart && cartSidebar){
    openCart.addEventListener('click', function(e){
      e.preventDefault();
      cartSidebar.classList.add('active');
    });
    closeCart.addEventListener('click', function(){
      cartSidebar.classList.remove('active');
    });
  }
});

</script>

</body>

</html>