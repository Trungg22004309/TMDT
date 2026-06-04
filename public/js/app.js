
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
