import '@splidejs/splide/dist/css/splide.min.css';
import Splide from '@splidejs/splide';

document.addEventListener('DOMContentLoaded', () => {
    const sliderEl = document.getElementById('zaal-slider');
    if (sliderEl) {
        new Splide(sliderEl, {
            type: 'loop',
            perPage: 1,
            autoplay: true,
            interval: 10000,
            pauseOnHover: true,
            arrows: true,
            pagination: true,
            gap: '0.75rem',
            speed: 600,
        }).mount();
    }
});
