<div id="cart-sidebar" class="cart-sidebar">
  <h2>Giỏ hàng</h2>
  <span id="close-cart">&times;</span>
  <ul>
    @php $tongtien = 0; @endphp
    @if($cart && $cart->items->count())
      @foreach($cart->items as $item)
        @php $thanhtien = $item->quantity * $item->product->giasanpham; $tongtien += $thanhtien; @endphp
        <li class="cart-item">
          <img src="{{ asset('uploadssp/'.$item->product->hinhanh) }}" alt="" />
          <div>
            <strong>{{ $item->product->tensanpham }}</strong><br>
            Giá: {{ number_format($item->product->giasanpham,0,',','.') }}₫<br>
            Số lượng: {{ $item->quantity }}
          </div>
          <form method="POST" action="{{ route('cart.remove',$item->id) }}">
            @csrf
            <button type="submit" class="delete-btn">✕</button>
          </form>
        </li>
      @endforeach
    @else
      <li>Giỏ hàng của bạn đang trống.</li>
    @endif
  </ul>

  <div class="cart-total">
    <p>Vận chuyển: <strong>Miễn phí</strong></p>
    <p>Tổng cộng: <strong>{{ number_format($tongtien,0,',','.') }}₫</strong></p>
  </div>
  <a href="{{ route('checkout.index') }}">
    <button class="checkout-btn" @if(!Auth::check()) disabled @endif>
      ĐI ĐẾN THANH TOÁN
    </button>
</a>

</div>
