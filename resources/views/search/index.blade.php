@extends('layouts.app')

@section('content')
<style>
  /* Khung form lọc */
.new-arrival form {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px;
  padding: 20px;
  background: #f9f9f9;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Input text */
.new-arrival form input[type="text"] {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
  min-width: 180px;
  transition: border-color 0.3s;
}
.new-arrival form input[type="text"]:focus {
  border-color: #f7c873;
  outline: none;
}

/* Select box */
.new-arrival form select {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
  min-width: 160px;
  background: #fff;
  transition: border-color 0.3s;
}
.new-arrival form select:focus {
  border-color: #f7c873;
  outline: none;
}

/* Nút tìm */
.new-arrival form button {
  padding: 8px 20px;
  background: #f7c873;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}
.new-arrival form button:hover {
  background: #e6b85f;
}

/* Phân trang */
.pagination {
  display: flex;
  justify-content: center;
  margin-top: 30px;
}
.pagination nav {
  display: flex;
  gap: 6px;
}
.pagination nav a,
.pagination nav span {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  text-decoration: none;
  font-size: 14px;
  color: #333;
}
.pagination nav .active span {
  background-color: #f7c873;
  color: #fff;
  border-color: #f7c873;
}

</style>
<section class="new-arrival">
  <h2>TÌM KIẾM SẢN PHẨM</h2>

  <form method="GET" action="{{ route('search.index') }}" style="text-align:center; margin-bottom:30px;">
    <input type="text" name="tukhoa" placeholder="Nhập tên sản phẩm..." value="{{ request('tukhoa') }}">

    <select name="danhmuc">
      <option value="">Tất cả danh mục</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id_danhmuc }}" {{ request('danhmuc')==$cat->id_danhmuc?'selected':'' }}>
          {{ $cat->tendanhmuc }}
        </option>
      @endforeach
    </select>

    <select name="thuonghieu">
      <option value="">Tất cả thương hiệu</option>
      @foreach($brands as $brand)
        <option value="{{ $brand->id_thuonghieu }}" {{ request('thuonghieu')==$brand->id_thuonghieu?'selected':'' }}>
          {{ $brand->tenthuonghieu }}
        </option>
      @endforeach
    </select>

    <select name="gioitinh">
      <option value="">Giới tính</option>
      <option value="Nam" {{ request('gioitinh')=='Nam'?'selected':'' }}>Nam</option>
      <option value="Nữ" {{ request('gioitinh')=='Nữ'?'selected':'' }}>Nữ</option>
    </select>

    <input type="text" name="mausac" placeholder="Màu sắc" value="{{ request('mausac') }}">

    <select name="sort">
      <option value="">Sắp xếp theo</option>
      <option value="asc" {{ request('sort')=='asc'?'selected':'' }}>Giá tăng dần</option>
      <option value="desc" {{ request('sort')=='desc'?'selected':'' }}>Giá giảm dần</option>
    </select>

    <button type="submit">Tìm</button>
  </form>

  <div class="product-container">
    @forelse($products as $product)
      <div class="product-card">
        <div class="product-icons">
          <form method="POST" action="{{ route('cart.add',$product->id_sanpham) }}">
            @csrf
            <button type="submit" class="cart-icon" title="Thêm vào giỏ">
              <i class="fa fa-shopping-cart"></i>
            </button>
          </form>
        </div>
        <a href="{{ route('product.show',$product->id_sanpham) }}">
          <img src="{{ asset('uploadssp/'.$product->hinhanh) }}" alt="{{ $product->tensanpham }}">
        </a>
        <p class="msp">{{ $product->masanpham }}</p>
        <p class="name">{{ $product->tensanpham }}</p>
        <p class="price">{{ number_format($product->giasanpham,0,',','.') }} đ</p>
      </div>
    @empty
      <p style="text-align:center;">Không tìm thấy sản phẩm phù hợp.</p>
    @endforelse
  </div>

  <div class="pagination">
            {{ $products->links('vendor.pagination.dots') }}
        </div>
</section>
@endsection
