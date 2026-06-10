<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-clock"></i></div>
        <div class="sidebar-brand-text mx-3">TClock Admin</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

<div class="sidebar-heading">
    Quản lý sản phẩm
</div>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.category.index') }}">
        <i class="fas fa-tags"></i>
        <span>Danh mục</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.product.index') }}">
        <i class="fas fa-box-open"></i>
        <span>Sản phẩm</span>
    </a>
</li>

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Bán hàng
</div>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.order.index') }}">
        <i class="fas fa-shopping-cart"></i>
        <span>Đơn hàng</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.review.index') }}">
        <i class="fas fa-comments"></i>
        <span>Bình luận</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.coupon.index') }}">
        <i class="fas fa-ticket-alt"></i>
        <span>Mã giảm giá</span>
    </a>
</li>

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Người dùng
</div>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.customer.index') }}">
        <i class="fas fa-users"></i>
        <span>Khách hàng</span>
    </a>
</li>

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Báo cáo
</div>





<li class="nav-item">
    <a class="nav-link"
       href="{{ route('admin.statistics.customer') }}">
        <i class="fas fa-users"></i>
        <span>Doanh thu khách hàng</span>
    </a>
</li>

<hr class="sidebar-divider">

<li class="nav-item">
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="nav-link border-0 bg-transparent text-white w-100 text-left">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng xuất</span>
        </button>
    </form>
</li>
</ul>
