@extends('layouts.app')

@section('content')
    <!-- Banner danh mục -->
    <div class="aspect-ratio-169">
        <img src="{{ asset('images/'.$category->hadanhmuc) }}" alt="{{ $category->tendanhmuc }}">
    </div>

    <!-- Sản phẩm theo danh mục -->
    <section class="new-arrival">
        <h2>SẢN PHẨM THEO DANH MỤC: {{ $category->tendanhmuc }}</h2>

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
                <p style="text-align:center;">Không có sản phẩm nào trong danh mục này.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->links('vendor.pagination.dots') }}
        </div>
    </section>
@endsection
