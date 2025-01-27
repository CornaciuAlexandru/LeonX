document.addEventListener("DOMContentLoaded", () => {
const swiper = new Swiper('.card-wrapper', {
    loop: true,
    spaceBetween: 20,
    slidesPerView: 3,

  
    // Pagination bullets
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      dynamicBullets: true
    },
  
    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  
  
    //Responsive breakpoints
    breakpoints: {
        0: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 4,
        },
      }
  
  });
  console.log('Swiper initialized:', swiper);
});

