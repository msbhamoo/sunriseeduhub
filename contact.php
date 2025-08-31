<!-- Navigation Bar -->
     <?php include 'includes/header.php'; ?>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Contact Us</h1>
                    <p class="lead">Get in Touch - We're Here to Help</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-5">
                    <h2 class="section-title">Send Us a Message</h2>
                    <p class="text-muted mb-4">Have questions about admissions, programs, or facilities? Fill out the form below and we'll get back to you within 24 hours.</p>
                    
                    <form class="contact-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="institution" class="form-label">Institution of Interest</label>
                            <select class="form-select" id="institution">
                                <option value="">Select Institution</option>
                                <option value="school">Sunrise International Public School</option>
                                <option value="college">Sunrise College for Higher Studies</option>
                                <option value="pharmacy">Sunrise Pharmacy College</option>
                                <option value="foundation">Surnise Career Academy</option>
                                <option value="general">General Inquiry</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" rows="5" required placeholder="Please describe your inquiry in detail..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </form>
                </div>
                
                <div class="col-lg-4">
                    <h3 class="mb-4">Contact Information</h3>
                    
                    <div class="contact-info-card mb-4 p-4 bg-light rounded-4">
                        <h5 class="text-primary mb-3"><i class="fas fa-map-marker-alt me-2"></i>Visit Us</h5>
                        <p class="mb-1"><strong>Main Campus</strong></p>
                        <p class="text-muted">Sunrise Edu Group<br>
                        Near Government Hospital<br>
                        Necchwa, Sikar<br>
                        Rajasthan 332025</p>
                    </div>
                    
                    <div class="contact-info-card mb-4 p-4 bg-light rounded-4">
                        <h5 class="text-success mb-3"><i class="fas fa-phone me-2"></i>Call Us</h5>
                        <p class="mb-1"><strong>Admission Office:</strong> +91 98765 43210</p>
                        <p class="mb-1"><strong>Administration:</strong> +91 98765 43211</p>
                        <p class="text-muted"><strong>WhatsApp Support:</strong> +91 98765 43210</p>
                    </div>
                    
                    <div class="contact-info-card mb-4 p-4 bg-light rounded-4">
                        <h5 class="text-info mb-3"><i class="fas fa-envelope me-2"></i>Email Us</h5>
                        <p class="mb-1"><strong>General:</strong> info@sunriseeduhub.com</p>
                        <p class="mb-1"><strong>Admissions:</strong> admissions@sunriseeduhub.com</p>
                        <p class="text-muted"><strong>Support:</strong> support@sunriseeduhub.com</p>
                    </div>
                    
                    <div class="contact-info-card p-4 bg-primary text-white rounded-4">
                        <h5 class="mb-3"><i class="fas fa-clock me-2"></i>Office Hours</h5>
                        <p class="mb-1"><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                        <p class="mb-1"><strong>Saturday:</strong> 9:00 AM - 2:00 PM</p>
                        <p class="mb-0"><strong>Sunday:</strong> Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Find Us on Map</h2>
                <p class="section-subtitle">Located in the heart of Necchwa, Sikar</p>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="map-container bg-white p-4 rounded-4 shadow-sm">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3535.076135228305!2d74.75369397575078!3d27.622158576231516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396b456810843369%3A0x4a8f70e3000e34fe!2ssunrise%20international%20school%2C%20Salasar%20-%20Sikar%20Rd%2C%20Nechwa%2C%20Rajasthan%20332026!5e0!3m2!1sen!2sin!4v1753027170783!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="mt-3 text-center">
                            <p class="text-muted mb-2">Click the map to open in Google Maps for directions</p>
                            <a href="https://goo.gl/maps/example" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-directions me-2"></i>Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Department Contacts -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Department Contacts</h2>
                <p class="section-subtitle">Reach out to specific departments for faster assistance</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-graduation-cap text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Admissions Office</h5>
                            <p class="text-muted">Application process, entrance tests, merit lists</p>
                            <p><strong>Phone:</strong> +91 98765 43210</p>
                            <p><strong>Email:</strong> admissions@sunriseeduhub.com</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-university text-success fs-1 mb-3"></i>
                            <h5 class="card-title">Academic Office</h5>
                            <p class="text-muted">Course information, academic calendar, examinations</p>
                            <p><strong>Phone:</strong> +91 98765 43211</p>
                            <p><strong>Email:</strong> academics@sunriseeduhub.com</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-rupee-sign text-info fs-1 mb-3"></i>
                            <h5 class="card-title">Accounts Office</h5>
                            <p class="text-muted">Fee payment, scholarships, financial assistance</p>
                            <p><strong>Phone:</strong> +91 98765 43212</p>
                            <p><strong>Email:</strong> accounts@sunriseeduhub.com</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-headset text-warning fs-1 mb-3"></i>
                            <h5 class="card-title">Student Support</h5>
                            <p class="text-muted">Student welfare, grievances, general support</p>
                            <p><strong>Phone:</strong> +91 98765 43213</p>
                            <p><strong>Email:</strong> support@sunriseeduhub.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What is the admission process?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The admission process involves filling out the application form, appearing for entrance tests (where applicable), and completing enrollment formalities upon selection. Detailed information is available on our Admissions page.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    What are the fee structures?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Fee structures vary by institution and program. School fees start from ₹25,000/year, college fees from ₹15,000/year, pharmacy courses from ₹45,000/year, and coaching programs from ₹35,000/year. Complete details are available on our Admissions page.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Do you provide transportation?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we provide safe and reliable bus transportation covering Sikar and surrounding areas. Transport fees are separate from tuition fees. Routes and schedules are available at the admission office.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Are scholarships available?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer merit-based and need-based scholarships for deserving students. Scholarship applications are available during the admission process. Contact our accounts office for detailed information about eligibility criteria.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="text-white mb-3">Ready to Visit Our Campus?</h2>
                    <p class="lead mb-4">Schedule a campus tour to experience our facilities firsthand and meet our faculty members.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <a href="tel:+919876543210" class="btn btn-light btn-lg me-2 mb-2">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                    <a href="https://wa.me/919876543210" target="_blank" class="btn btn-outline-light btn-lg mb-2">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-warning mb-3">
                        <i class="fas fa-sun me-2"></i>
                        Sunrise Edu Group
                    </h5>
                    <p class="text-light-50">Empowering minds, shaping futures. Quality education with values for over 25 years in Rajasthan.</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-4">
                            <h6 class="text-warning mb-3">Quick Links</h6>
                            <ul class="list-unstyled">
                                <li><a href="home.html" class="text-light-50 text-decoration-none">Home</a></li>
                                <li><a href="about.html" class="text-light-50 text-decoration-none">About Us</a></li>
                                <li><a href="institutions.html" class="text-light-50 text-decoration-none">Institutions</a></li>
                                <li><a href="admissions.html" class="text-light-50 text-decoration-none">Admissions</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-warning mb-3">Contact Info</h6>
                            <p class="text-light-50 mb-1"><i class="fas fa-map-marker-alt me-2"></i>Necchwa, Sikar, Rajasthan</p>
                            <p class="text-light-50 mb-1"><i class="fas fa-phone me-2"></i>+91 98765 43210</p>
                            <p class="text-light-50"><i class="fas fa-envelope me-2"></i>info@sunriseeduhub.com</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-warning mb-3">Follow Us</h6>
                            <p class="text-light-50 mb-1">Stay connected for latest updates</p>
                            <div class="social-links">
                                <a href="#" class="text-light me-2"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="text-light me-2"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="text-light me-2"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 bg-secondary">
            
            <div class="text-center">
                <p class="text-light-50 mb-0">&copy; 2025 Sunrise Edu Group. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Contact form submission
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you within 24 hours.');
        });
    </script>
</body>
</html>