<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>{{ config('app.name', 'TCLOCK') }}</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('js/app.js') }}">
  <link rel="stylesheet" href="{{ asset('js/cart.js') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <style>
 .user-dropdown{
    position: relative;
}

.user-btn{
    display:flex;
    align-items:center;
    gap:8px;

    background:#fff;
    border:1px solid #e5e5e5;
    border-radius:30px;

    cursor:pointer;

    transition:.3s;
}

.user-btn:hover{
    background:#f8f8f8;
    border-color:#005A9E;
}

.user-btn i:first-child{
    font-size:18px;
}

.dropdown-menu{
    position:absolute;
    top:55px;
    right:0;

    width:240px;

    background:#fff;
    border-radius:12px;

    box-shadow:0 10px 30px rgba(0,0,0,.15);

    overflow:hidden;

    opacity:0;
    visibility:hidden;
    transform:translateY(10px);

    transition:.25s ease;

    z-index:9999;
}

.dropdown-menu.show{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}

.dropdown-menu a,
.dropdown-menu button{

    display:flex;
    align-items:center;
    gap:12px;

    width:100%;

    padding:14px 18px;

    text-decoration:none;
    color:#333;

    font-size:15px;
    font-weight:500;

    background:none;
    border:none;

    cursor:pointer;

    transition:.25s;
}

.dropdown-menu a:hover{
    background:#f4f8fc;
    color:#005A9E;
    padding-left:24px;
}

.dropdown-menu button:hover{
    background:#fff1f1;
    color:#dc3545;
    padding-left:24px;
}

.dropdown-menu form{
    margin:0;
}

.dropdown-menu a i,
.dropdown-menu button i{
    width:18px;
    text-align:center;
}

.dropdown-menu::before{
    content:'';

    position:absolute;

    top:-8px;
    right:20px;

    width:16px;
    height:16px;

    background:white;

    transform:rotate(45deg);

    box-shadow:-2px -2px 5px rgba(0,0,0,.03);
}

/* CSS Thông báo */
.toast-message{
    position: fixed;
    top: 25px;
    right: 25px;
    z-index: 99999;

    min-width: 320px;
    max-width: 450px;

    padding: 15px 20px;
    border-radius: 12px;

    color: #fff;
    font-size: 14px;
    font-weight: 500;

    display: flex;
    align-items: center;
    gap: 10px;

    box-shadow: 0 10px 25px rgba(0,0,0,.15);

    animation: slideIn .4s ease;
}

.success-toast{
    background: #16a34a;
}

.error-toast{
    background: #dc2626;
}

@keyframes slideIn{
    from{
        opacity: 0;
        transform: translateX(100%);
    }
    to{
        opacity: 1;
        transform: translateX(0);
    }
}
 </style>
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
        <div class="user-dropdown">
    <button type="button" class="user-btn" id="userBtn">
        <i class="fa fa-user"></i>
        <i class="fa fa-chevron-down"></i>
    </button>

    <div class="dropdown-menu" id="userMenu">

<a href="{{ route('profile') }}">
    <i class="fa fa-user-circle"></i>
    Hồ sơ cá nhân
</a>

<a href="{{ route('orders.history') }}">
    <i class="fa fa-clock-rotate-left"></i>
    Lịch sử đơn hàng
</a>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">
        <i class="fa fa-right-from-bracket"></i>
        Đăng xuất
    </button>
</form>

</div>
@else
<a href="{{ route('login') }}">
    <i class="fa fa-user"></i>
</a>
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
  
  @if(session('success'))
    <div class="toast-message success-toast">
        <i class="fa fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="toast-message error-toast">
        <i class="fa fa-circle-xmark"></i>
        {{ session('error') }}
    </div>
@endif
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
<script>
document.addEventListener('DOMContentLoaded', function () {

    const userBtn = document.getElementById('userBtn');
    const userMenu = document.getElementById('userMenu');

    if(userBtn && userMenu){

        userBtn.addEventListener('click', function(e){
            e.stopPropagation();
            userMenu.classList.toggle('show');
        });

        document.addEventListener('click', function(e){

            if(
                !userBtn.contains(e.target) &&
                !userMenu.contains(e.target)
            ){
                userMenu.classList.remove('show');
            }

        });

    }

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function(){

    const toast = document.querySelector('.toast-message');

    if(toast){
        setTimeout(() => {
            toast.style.transition = 'all .4s';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';

            setTimeout(() => {
                toast.remove();
            },400);
        },3000);
    }

});
</script>
</body>

</html>