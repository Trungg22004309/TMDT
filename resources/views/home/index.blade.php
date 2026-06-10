@extends('layouts.app')

@section('content')
<section id="slides">
    <div class="aspect-ratio-169">
        <img src="{{ asset('images/slide1.png') }}">
        <img src="{{ asset('images/slide2.png') }}">
        <img src="{{ asset('images/cartier.jpg') }}">
        <img src="{{ asset('images/rolex.jpg') }}">
        <img src="{{ asset('images/gucci.png') }}">
    </div>
    <div class="dot-container">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
</section>
<script>

const imgPosition = document.querySelectorAll(".aspect-ratio-169 img")
const imgContainer = document.querySelector('.aspect-ratio-169')
const dotItem = document.querySelectorAll(".dot")

let imgNumber = imgPosition.length
let index = 0
imgPosition.forEach(function(images,index){
    images.style.left = index * 100 +"%"
    dotItem[index].addEventListener("click",function(){
    slides(index)
    })
})
function imgSlide(){
    index++;
    console.log(index);
    if(index >= imgNumber){index=0}
    imgContainer.style.left = "-" +index*100 + "%";
    slides(index)
}
function slides(index){
    imgContainer.style.left = "-" +index*100 + "%";
    const dotActive = document.querySelector('.active')
    dotActive.classList.remove("active")
    dotItem[index].classList.add("active")
}
setInterval(imgSlide,2000);
</script>




<div class="brand-slider-container">
    <h2 class="brand-title"><span></span>ĐỒNG HỒ HIỆU<span></span></h2>
    <div class="brand-slider" id="slider">
        <div class="brand-track" id="track">
            <img src="{{ asset('SLIDETH/hublot.png') }}" alt="Hublot">
            <img src="{{ asset('SLIDETH/cartier.png') }}" alt="Cartier">
            <img src="{{ asset('SLIDETH/chris.png') }}" alt="Christian Dior">
            <img src="{{ asset('SLIDETH/patek.png') }}" alt="Patek Philippe">
            <img src="{{ asset('SLIDETH/zenith.png') }}" alt="Zenith">
            <img src="{{ asset('SLIDETH/iwc.png') }}" alt="IWC">
            <img src="{{ asset('SLIDETH/jaeger.png') }}" alt="Jaeger-LeCoultre">
        </div>
    </div>
</div>

<script>
const track = document.getElementById("track");
const slider = document.getElementById("slider");
const logos = Array.from(track.children);
const spacing =100;
let speed = 1;
let positions = [];
let isPaused = false;

let loaded = 0;

// Dùng để lưu vị trí chuột khi bắt đầu kéo
let isDragging = false;
let startX = 0;
let currentX = 0;

logos.forEach((img, i) => {
  img.onload = () => {
    loaded++;
    if (loaded === logos.length) {
      initPositions();
      animate();
    }
  };

  if (img.complete) {
    img.onload();
  }
});

function initPositions() {
  positions = [];
  let totalWidth = 0;

  logos.forEach((logo, index) => {
    const width = logo.offsetWidth;
    logo.style.left = totalWidth + "px";
    positions.push(totalWidth);
    totalWidth += width + spacing;
  });
}

function animate() {
  if (!isPaused && !isDragging) {
    for (let i = 0; i < logos.length; i++) {
      positions[i] -= speed;

      const logoWidth = logos[i].offsetWidth;
      if (positions[i] + logoWidth < 0) {
        const maxPos = Math.max(...positions);
        positions[i] = maxPos + spacing + logoWidth;
      }

      logos[i].style.left = positions[i] + "px";
    }
  }
  requestAnimationFrame(animate);
}

// Dừng khi hover vào slider
slider.addEventListener("mouseenter", () => {
  isPaused = true;
});

slider.addEventListener("mouseleave", () => {
  isPaused = false;
});

// Bắt đầu kéo chuột
slider.addEventListener("mousedown", (e) => {
  isDragging = true;
  startX = e.clientX;
  currentX = startX;
  isPaused = true; // Dừng animation khi kéo
  slider.style.cursor = "grabbing";
});

// Kéo chuột
slider.addEventListener("mousemove", (e) => {
  if (!isDragging) return;

  const dx = e.clientX - currentX; // khoảng cách di chuyển
  currentX = e.clientX;

  // Cập nhật vị trí ảnh theo hướng kéo
  for (let i = 0; i < logos.length; i++) {
    positions[i] += dx;
    logos[i].style.left = positions[i] + "px";
  }
});

// Kết thúc kéo chuột
slider.addEventListener("mouseup", () => {
  isDragging = false;
  isPaused = false; // tiếp tục animation sau khi thả chuột
  slider.style.cursor = "grab";
});

// Khi chuột rời khỏi vùng kéo thì cũng kết thúc kéo
slider.addEventListener("mouseleave", () => {
  if (isDragging) {
    isDragging = false;
    isPaused = false;
    slider.style.cursor = "grab";
  }
});

// Mặc định con trỏ chuột là grab khi hover vào slider
slider.style.cursor = "grab";

</script>

<section class="new-arrival">
  <h2>SẢN PHẨM NỔI BẬT</h2>
  <div class="product-container">
    @foreach($products as $product)
      <div class="product-card">
        <a href="{{ route('product.show',$product->id_sanpham) }}">
          <img src="{{ asset('uploadssp/'.$product->hinhanh) }}">
        </a>
        <p class="msp">{{ $product->masanpham }}</p>
        <p class="name">{{ $product->tensanpham }}</p>
        <p class="price">{{ number_format($product->giasanpham,0,',','.') }} VND</p>
      </div>
    @endforeach
  </div>
  {{ $products->links('vendor.pagination.dots') }}

</section>
<section class="new-arrival" style="background-color: #fafafa; padding: 40px 0; margin-top: 20px; border-top: 2px solid #eee;">
  <h2 style="color: #d9a441;">DANH CHO BẠN HÔM NAY</h2>
  <div class="product-container">
    @foreach($recommendedProducts as $product)
      <div class="product-card">
        <a href="{{ route('product.show', $product->id_sanpham) }}">
          <img src="{{ asset('uploadssp/' . $product->hinhanh) }}">
        </a>
        <p class="msp">{{ $product->masanpham }}</p>
        <p class="name">{{ $product->tensanpham }}</p>
        <p class="price">{{ number_format($product->giasanpham, 0, ',', '.') }} VND</p>
      </div>
    @endforeach
  </div>
</section>

<section class="product-categories">
  <h2>DANH MỤC NỔI BẬT</h2>

  <div class="category-grid">
    <div class="category-card">
      <a href="{{ url('category/11') }}"><img src="{{ asset('images/nam.png') }}"></a>
      <h3>ĐỒNG HỒ NAM</h3>
      <p>Từ những thương hiệu nổi tiếng nhất góp mặt.</p>
      <a href="{{ url('category/11') }}" class="brand-title">KHÁM PHÁ NGAY</a>
    </div>

    <div class="category-card">
      <a href="{{ url('category/8') }}"><img src="{{ asset('images/nu.png') }}"></a>
      <h3>ĐỒNG HỒ NỮ</h3>
      <p>Từ những thương hiệu nổi tiếng nhất góp mặt.</p>
      <a href="{{ url('category/8') }}" class="brand-title">KHÁM PHÁ NGAY</a>
    </div>

    <div class="category-card">
      <a href="{{ url('category/9') }}"><img src="{{ asset('images/applewatch.jpg') }}"></a>
      <h3>APPLEWATCH</h3>
      <p>Từ những thương hiệu nổi tiếng nhất góp mặt.</p>
      <a href="{{ url('category/9') }}" class="brand-title">KHÁM PHÁ NGAY</a>
    </div>

    <div class="category-card">
      <a href="{{ url('category/16') }}"><img src="{{ asset('images/cartier.jpg') }}"></a>
      <h3>CARTIER</h3>
      <p>Từ những thương hiệu nổi tiếng nhất góp mặt.</p>
      <a href="{{ url('category/16') }}" class="brand-title">KHÁM PHÁ NGAY</a>
    </div>
  </div>
</section>




@endsection
