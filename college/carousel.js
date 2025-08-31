document.addEventListener('DOMContentLoaded', function() {
    // Carousel functionality
    const carousel = document.querySelector('.carousel');
    const carouselInner = document.querySelector('.carousel-inner');
    const carouselItems = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.carousel-indicator');
    const prevBtn = document.querySelector('.carousel-control-prev');
    const nextBtn = document.querySelector('.carousel-control-next');
    
    let currentIndex = 0;
    const itemCount = carouselItems.length;
    
    // Set first item as active initially
    carouselItems[0].classList.add('active');
    
    // Function to show a specific slide
    function showSlide(index) {
        // Update current index
        currentIndex = index;
        
        // Update carousel inner transform
        carouselInner.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        // Update indicators
        indicators.forEach((indicator, i) => {
            if (i === currentIndex) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }
    
    // Handle prev button click
    prevBtn.addEventListener('click', function() {
        let newIndex = currentIndex - 1;
        if (newIndex < 0) {
            newIndex = itemCount - 1;
        }
        showSlide(newIndex);
    });
    
    // Handle next button click
    nextBtn.addEventListener('click', function() {
        let newIndex = currentIndex + 1;
        if (newIndex >= itemCount) {
            newIndex = 0;
        }
        showSlide(newIndex);
    });
    
    // Handle indicator clicks
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function() {
            showSlide(index);
        });
    });
    
    // Auto-slide functionality
    function autoSlide() {
        let newIndex = currentIndex + 1;
        if (newIndex >= itemCount) {
            newIndex = 0;
        }
        showSlide(newIndex);
    }
    
    // Set auto-slide interval to 5 seconds
    const slideInterval = setInterval(autoSlide, 5000);
    
    // Pause auto-slide on hover
    carousel.addEventListener('mouseenter', function() {
        clearInterval(slideInterval);
    });
    
    // Resume auto-slide when mouse leaves
    carousel.addEventListener('mouseleave', function() {
        clearInterval(slideInterval);
        setInterval(autoSlide, 5000);
    });

    // Handle touch events for mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    carousel.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    });
    
    carousel.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        if (touchStartX - touchEndX > 50) {
            // Swipe left, show next slide
            let newIndex = currentIndex + 1;
            if (newIndex >= itemCount) {
                newIndex = 0;
            }
            showSlide(newIndex);
        } else if (touchEndX - touchStartX > 50) {
            // Swipe right, show previous slide
            let newIndex = currentIndex - 1;
            if (newIndex < 0) {
                newIndex = itemCount - 1;
            }
            showSlide(newIndex);
        }
    }
});