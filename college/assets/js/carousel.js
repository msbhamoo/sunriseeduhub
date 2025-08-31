document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel');
    const items = carousel.querySelectorAll('.carousel-item');
    const indicators = carousel.querySelectorAll('.carousel-indicator');
    const prevBtn = carousel.querySelector('.carousel-control-prev');
    const nextBtn = carousel.querySelector('.carousel-control-next');
    let currentIndex = 0;
    let interval;

    // Function to show specific slide
    function showSlide(index) {
        // Remove active class from current items
        items[currentIndex].classList.remove('active');
        indicators[currentIndex].classList.remove('active');
        
        // Update current index
        currentIndex = index;
        
        // Add active class to new items
        items[currentIndex].classList.add('active');
        indicators[currentIndex].classList.add('active');
    }

    // Function to show next slide
    function nextSlide() {
        let index = currentIndex + 1;
        if (index >= items.length) index = 0;
        showSlide(index);
    }

    // Function to show previous slide
    function prevSlide() {
        let index = currentIndex - 1;
        if (index < 0) index = items.length - 1;
        showSlide(index);
    }

    // Add click events to indicators
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showSlide(index);
            resetInterval();
        });
    });

    // Add click events to control buttons
    prevBtn.addEventListener('click', () => {
        prevSlide();
        resetInterval();
    });

    nextBtn.addEventListener('click', () => {
        nextSlide();
        resetInterval();
    });

    // Function to start auto rotation
    function startInterval() {
        interval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    // Function to reset interval
    function resetInterval() {
        clearInterval(interval);
        startInterval();
    }

    // Show first slide and start auto rotation
    showSlide(0);
    startInterval();

    // Pause auto rotation when hovering over carousel
    carousel.addEventListener('mouseenter', () => clearInterval(interval));
    carousel.addEventListener('mouseleave', startInterval);
});
