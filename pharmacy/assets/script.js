// Main JavaScript file for Sunrise College of Pharmacy Website

document.addEventListener('DOMContentLoaded', function() {
    console.log('Document ready!');
    
    // Initialize components
    initNavbar();
    initAnimatedCounters();
    initTypingEffect();
    initScrollAnimation();
    initFormValidation();
    initGalleryFilters();
    initFacultyFilters();
    initGalleryModal();
});

// Navbar scroll behavior
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('shadow');
            }
        });
    }
}

// Animated number counters
function initAnimatedCounters() {
    const counters = document.querySelectorAll('.stat-number');
    
    if (counters.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const countTo = parseInt(target.getAttribute('data-count'));
                    const duration = 2000; // Animation duration in milliseconds
                    let count = 0;
                    const interval = Math.floor(duration / countTo);
                    
                    const counter = setInterval(() => {
                        count++;
                        target.textContent = count;
                        
                        if (count >= countTo) {
                            clearInterval(counter);
                            target.textContent = countTo;
                        }
                    }, interval);
                    
                    // Once animated, unobserve the element
                    observer.unobserve(target);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
}

// Typing effect for hero section
function initTypingEffect() {
    const typingElement = document.querySelector('.typing-text');
    
    if (typingElement) {
        const text = typingElement.textContent;
        typingElement.textContent = '';
        
        let i = 0;
        const typeEffect = setInterval(() => {
            if (i < text.length) {
                typingElement.textContent += text.charAt(i);
                i++;
            } else {
                clearInterval(typeEffect);
            }
        }, 100);
    }
}

// Scroll animations
function initScrollAnimation() {
    const animatedElements = document.querySelectorAll('.feature-box, .program-card, .faculty-card, .gallery-card');
    
    if (animatedElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
}

// Form validation
function initFormValidation() {
    // Brochure form validation
    const brochureForm = document.getElementById('brochureForm');
    if (brochureForm) {
        brochureForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            if (validateForm(brochureForm)) {
                // Simulate form submission
                const formMessage = document.createElement('div');
                formMessage.className = 'alert alert-success mt-3';
                formMessage.textContent = 'Thank you! Your brochure request has been submitted.';
                brochureForm.appendChild(formMessage);
                
                // Reset form after successful submission
                setTimeout(() => {
                    brochureForm.reset();
                    formMessage.remove();
                    
                    // Close modal if it's open
                    const modal = document.getElementById('brochureModal');
                    if (modal) {
                        const bsModal = bootstrap.Modal.getInstance(modal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    }
                }, 3000);
            }
        });
    }
    
    // Admission Enquiry form validation
    const admissionForm = document.getElementById('admissionEnquiryForm');
    if (admissionForm) {
        admissionForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            if (validateForm(admissionForm)) {
                const formMessage = document.querySelector('.form-message');
                formMessage.className = 'form-message mt-3 text-center alert alert-success';
                formMessage.textContent = 'Thank you for your enquiry! Our admission team will contact you soon.';
                formMessage.style.display = 'block';
                
                // Reset form after successful submission
                setTimeout(() => {
                    admissionForm.reset();
                    formMessage.style.display = 'none';
                }, 5000);
            }
        });
    }
    
    // Contact form validation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            if (validateForm(contactForm)) {
                const formMessage = document.querySelector('.form-message');
                formMessage.className = 'form-message mt-3 text-center alert alert-success';
                formMessage.textContent = 'Thank you for your message! We will get back to you soon.';
                formMessage.style.display = 'block';
                
                // Reset form after successful submission
                setTimeout(() => {
                    contactForm.reset();
                    formMessage.style.display = 'none';
                }, 5000);
            }
        });
    }
}

// Generic form validation function
function validateForm(form) {
    let isValid = true;
    const formElements = form.elements;
    
    // Clear previous validation messages
    const invalidFeedbacks = form.querySelectorAll('.invalid-feedback');
    invalidFeedbacks.forEach(feedback => {
        feedback.style.display = 'none';
    });
    
    // Reset invalid classes
    const invalidInputs = form.querySelectorAll('.is-invalid');
    invalidInputs.forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Check each required input
    for (let i = 0; i < formElements.length; i++) {
        const element = formElements[i];
        
        if (element.hasAttribute('required')) {
            let elementIsValid = true;
            
            // Text, textarea, select validation
            if (element.type === 'text' || element.type === 'textarea' || element.tagName === 'SELECT' || element.type === 'tel') {
                if (element.value.trim() === '') {
                    elementIsValid = false;
                }
            }
            
            // Email validation
            if (element.type === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(element.value)) {
                    elementIsValid = false;
                }
            }
            
            // Checkbox validation
            if (element.type === 'checkbox') {
                if (!element.checked) {
                    elementIsValid = false;
                }
            }
            
            // Phone validation
            if (element.type === 'tel') {
                const phoneRegex = /^\+?[0-9\s-]{10,15}$/;
                if (element.value && !phoneRegex.test(element.value)) {
                    elementIsValid = false;
                }
            }
            
            // Update validation UI
            if (!elementIsValid) {
                element.classList.add('is-invalid');
                
                // Show feedback message
                const feedback = element.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.style.display = 'block';
                }
                
                isValid = false;
            }
        }
    }
    
    return isValid;
}

// Gallery filters for Facilities page
function initGalleryFilters() {
    const galleryFilterBtns = document.querySelectorAll('.gallery-filter-btn');
    
    if (galleryFilterBtns.length > 0) {
        galleryFilterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                galleryFilterBtns.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                // Filter gallery items
                const galleryItems = document.querySelectorAll('.gallery-item');
                galleryItems.forEach(item => {
                    if (filter === 'all' || item.classList.contains(filter)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }
}

// Faculty filters for Faculty page
function initFacultyFilters() {
    const facultyFilterBtns = document.querySelectorAll('.faculty-filter-btn');
    
    if (facultyFilterBtns.length > 0) {
        facultyFilterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                facultyFilterBtns.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                // Filter faculty items
                const facultyItems = document.querySelectorAll('.faculty-item');
                facultyItems.forEach(item => {
                    if (filter === 'all' || item.classList.contains(filter)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }
}

  /* AOS init */
  AOS.init({ duration: 800, once: true });

  /* Back-to-top */
  const btt = document.getElementById('backToTop');
  window.addEventListener('scroll', () => btt.style.display = window.scrollY > 300 ? 'block' : 'none');
  btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* Cookie consent */
  if (!localStorage.getItem('cookiesAccepted')) {
    document.getElementById('cookieConsent').style.display = 'block';
  }
  function acceptCookies() {
    localStorage.setItem('cookiesAccepted', 'true');
    document.getElementById('cookieConsent').remove();
  }

// Gallery modal for Facilities page
function initGalleryModal() {
    const galleryButtons = document.querySelectorAll('.gallery-btn');
    
    if (galleryButtons.length > 0) {
        galleryButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modalImage = document.getElementById('modalImage');
                const modalTitle = document.querySelector('.modal-title');
                
                if (modalImage && modalTitle) {
                    modalImage.src = this.getAttribute('data-img');
                    modalTitle.textContent = this.getAttribute('data-title');
                }
            });
        });
    }
}