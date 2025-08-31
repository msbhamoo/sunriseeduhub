// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;
    
    // Check for saved dark mode preference
    const darkMode = localStorage.getItem('darkMode');
    
    if (darkMode === 'enabled') {
        body.classList.add('dark-mode');
        if (darkModeToggle) darkModeToggle.checked = true;
    }
    
    if (darkModeToggle) {
        darkModeToggle.addEventListener('change', function() {
            if (this.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', null);
            }
        });
    }

    // Counter Animation with support for percentage and plus signs
    const countersWithSymbols = document.querySelectorAll('.counter');
    if (countersWithSymbols.length > 0) {
        countersWithSymbols.forEach(counter => {
            const originalText = counter.innerText;
            const hasPlus = originalText.includes('+');
            const hasPercent = originalText.includes('%');
            // Remove special characters for calculation
            const numberOnly = parseInt(originalText.replace(/[^0-9]/g, ''));
            
            let currentNumber = 0;
            const duration = 2000; // 2 seconds
            const steps = 50;
            const increment = numberOnly / steps;
            
            const updateCounter = () => {
                currentNumber = Math.min(currentNumber + increment, numberOnly);
                let displayText = Math.round(currentNumber).toString();
                if (hasPlus) displayText += '+';
                if (hasPercent) displayText += '%';
                counter.innerText = displayText;
                
                if (currentNumber < numberOnly) {
                    setTimeout(updateCounter, duration / steps);
                }
            };
            
            // Start the counter animation when the element is in view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });
    }

    // Navbar Scroll Effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    }

    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    if (counters.length > 0) {
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.target);
            const suffix = counter.dataset.suffix || '';
            let current = 0;
            
            const updateCounter = () => {
                const increment = target / 60; // Will complete in ~1 second at 60fps
                
                if (current < target) {
                    current += increment;
                    if (current > target) current = target;
                    counter.textContent = Math.round(current) + suffix;
                    requestAnimationFrame(updateCounter);
                }
            };

            // Start animation when counter is in view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });
    }
});
