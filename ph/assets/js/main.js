/**
 * Sunrise College of Pharmacy Website
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Add active class to current page nav item
    const currentPage = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(function(link) {
        const href = link.getAttribute('href');
        if (href === currentPage || (currentPage === '' && href === 'index.php')) {
            link.parentElement.classList.add('active');
        }
    });
    
    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    
    // Counter Animation for Stats
    const counterElements = document.querySelectorAll('.counter-number');
    
    function animateCounter() {
        counterElements.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const count = parseInt(counter.innerText);
            const increment = Math.trunc(target / 100);
            
            if (count < target) {
                counter.innerText = count + increment;
                setTimeout(animateCounter, 30);
            } else {
                counter.innerText = target;
            }
        });
    }
    
    // Trigger counter animation when scrolled into view
    const counterSection = document.querySelector('.counter-section');
    if (counterSection) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                animateCounter();
            }
        });
        
        observer.observe(counterSection);
    }
    
    // Mobile Menu
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = document.querySelector(this.getAttribute('href'));
            
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Form validation for contact and newsletter forms
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                // Here you would normally submit the form or handle it via AJAX
                // For demo purposes, prevent default and show success message
                event.preventDefault();
                const formType = form.classList.contains('newsletter-form') ? 'newsletter' : 'contact';
                
                if (formType === 'newsletter') {
                    alert('Thank you for subscribing to our newsletter!');
                } else {
                    alert('Thank you for your message. We will get back to you shortly!');
                }
                
                form.reset();
            }
            
            form.classList.add('was-validated');
        }, false);
    });

    // Testimonial slider initialization (if needed with a library like Slick)
    // This would be implemented if you add a slider library like Slick Slider
    
    // Gallery lightbox functionality
    // This would be implemented if you add a lightbox library
    
    // If you're using the gallery without a library, you can add a simple modal functionality
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (galleryItems.length > 0) {
        galleryItems.forEach(item => {
            item.addEventListener('click', function() {
                const imgSrc = this.querySelector('img').src;
                const imgAlt = this.querySelector('img').alt;
                
                // Create modal with the image (this is a simple example)
                const modal = document.createElement('div');
                modal.classList.add('modal-gallery');
                modal.innerHTML = `
                    <div class="modal-gallery-content">
                        <span class="modal-gallery-close">&times;</span>
                        <img src="${imgSrc}" alt="${imgAlt}" class="modal-gallery-img">
                        <p>${imgAlt}</p>
                    </div>
                `;
                
                document.body.appendChild(modal);
                
                // Close modal on click
                modal.querySelector('.modal-gallery-close').addEventListener('click', function() {
                    document.body.removeChild(modal);
                });
                
                // Close modal when clicking outside the image
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        document.body.removeChild(modal);
                    }
                });
            });
        });
    }
});