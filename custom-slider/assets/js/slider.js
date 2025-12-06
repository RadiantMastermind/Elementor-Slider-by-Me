document.addEventListener('DOMContentLoaded', function() {
    const sliders = document.querySelectorAll('.custom-slider .swiper');
    
    sliders.forEach(slider => {
        new Swiper(slider, {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            autoplay: {
                delay: 5000,
            },
            preloadImages: true,
            lazy: {
                loadPrevNext: true
            }
        });
    });
});