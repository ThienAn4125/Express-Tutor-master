document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector('.carousel-track');
    if (!track) return;
    const profiles = Array.from(track.children);
    const nextButton = document.querySelector('.next');
    const prevButton = document.querySelector('.prev');

    let currentIndex = 0;

    function updateCarousel() {
        profiles.forEach((profile, index) => {
            profile.classList.toggle('active', index === currentIndex);
        });
        const active = profiles[currentIndex];
        const offset = track.offsetWidth / 2 - (active.offsetLeft + active.offsetWidth / 2);
        track.style.transform = `translateX(${offset}px)`;
    }

    nextButton.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % profiles.length;
        updateCarousel();
    });

    prevButton.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + profiles.length) % profiles.length;
        updateCarousel();
    });

    window.addEventListener('resize', updateCarousel);
    window.addEventListener('load', updateCarousel);

    updateCarousel();
});