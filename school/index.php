
<?php include 'includes/header.php'; ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="hero-bg" style="background-image: url('https://placehold.co/1200x600/hero.jpg');"></div>
                    <div class="hero-middle" style="background-image: url('https://placehold.co/1200x600/middlelayer.jpg');"></div>
                    <div class="hero-foreground">
                        <img src="https://placehold.co/200x100/birds.jpg" alt="" class="img-fluid birds" style="position: absolute; top: 100px; right: 100px; width: 200px;">
                    </div>
                    <div class="container hero-content">
                        <div class="hero-text">
                            <p class="sanskrit-text mb-2">विद्या ददाति विनयम्</p>
                            <h1>Shaping Tomorrow's Leaders Today</h1>
                            <p>Excellence in education with traditional values and modern approach at Sunrise International Public School, Nechhwa</p>
                            <a href="<?php echo $rootPath; ?>/school/pages/admissions.php" class="btn btn-lg btn-outline-light px-4 me-3"><i class="fas fa-book-open me-2"></i> Learn More</a>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="hero-bg" style="background-image: url('https://placehold.co/1200x600/scenery.jpg');"></div>
                    <div class="hero-middle" style="background-image: url('https://placehold.co/1200x600/middlelayer.jpg');"></div>
                    <div class="hero-foreground">
                        <img src="https://placehold.co/200x100/birds.jpg" alt="" class="img-fluid birds" style="position: absolute; top: 100px; left: 100px; width: 200px;">
                    </div>
                    <div class="container hero-content">
                        <div class="hero-text">
                            <p class="sanskrit-text mb-2">अभ्यासात् जायते विद्या</p>
                            <h1>Preparing Champions for Life</h1>
                            <p>Specialized coaching for NDA, SAINIK, RIMC, Olympiads and other competitive exams</p>
                            <a href="pages/competitive.php" class="btn btn-lg btn-outline-light px-4 me-3"><i class="fas fa-trophy me-2"></i> Our Programs</a>
                        </div>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="hero-bg" style="background-image: url('https://placehold.co/1200x600/Adventure.jpg');"></div>
                    <div class="hero-middle" style="background-image: url('https://placehold.co/1200x600/middlelayer.jpg');"></div>
                    <div class="hero-foreground">
                        <img src="https://placehold.co/200x100/birds.jpg" alt="" class="img-fluid birds" style="position: absolute; bottom: 100px; right: 150px; width: 200px;">
                    </div>
                    <div class="container hero-content">
                        <div class="hero-text">
                            <p class="sanskrit-text mb-2">विद्या धनं सर्व धनं प्रधानम्</p>
                            <h1>Building Character, Nurturing Minds</h1>
                            <p>CBSE affiliated school with state-of-the-art facilities and experienced faculty</p>
                            <a href="pages/about.php" class="btn btn-lg btn-outline-light px-4 me-3"><i class="fas fa-info-circle me-2"></i> About Us</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hero CTA Panel -->
            <div class="hero-cta d-none d-lg-block">
                <a href="pages/admissions.php" class="floating-btn primary"><i class="fas fa-user-plus"></i> Apply Now</a>
                <a href="tel:+919876543210" class="floating-btn"><i class="fas fa-phone-alt"></i> Call Now</a>
                <a href="#" class="floating-btn" data-bs-toggle="modal" data-bs-target="#virtualTourModal"><i class="fas fa-street-view"></i> Virtual Tour</a>
            </div>
        </div>
    </section>
    <!-- About Section -->
    <section class="about-section scroll-reveal" id="about">
        <div class="container">
         
            <h2 class="section-title">About Our School</h2>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="<?php echo $rootPath; ?>/school/public/images/school.png" alt="Sunrise International Public School Building" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text indian-border">
                        <h3>Welcome to Sunrise International Public School</h3>
                        <p>Established in 2009, Sunrise International Public School, Nechhwa is a CBSE-affiliated institution committed to providing quality education that balances academic excellence with character development.</p>
                        <p>Our school is renowned for its holistic approach to education, blending traditional Indian values with modern teaching methodologies. We take pride in our specialized programs preparing students for competitive examinations like NDA, SAINIK, RIMC, and various Olympiads.</p>
                        <p>With over 150 dedicated teaching staff and state-of-the-art infrastructure, we create an environment that nurtures curiosity, creativity, and critical thinking skills in our students.</p>
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-2 fa-2x"></i>
                                    <div>
                                        <h5 class="mb-0">CBSE Curriculum</h5>
                                        <p class="mb-0 small">Affiliated since 2009</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-users text-primary me-2 fa-2x"></i>
                                    <div>
                                        <h5 class="mb-0">Small Class Size</h5>
                                        <p class="mb-0 small">Individual attention</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-laptop text-warning me-2 fa-2x"></i>
                                    <div>
                                        <h5 class="mb-0">Smart Classrooms</h5>
                                        <p class="mb-0 small">Modern technology</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-shield-alt text-danger me-2 fa-2x"></i>
                                    <div>
                                        <h5 class="mb-0">Safe Environment</h5>
                                        <p class="mb-0 small">CCTV monitored</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="pages/about.php" class="btn btn-primary mt-3"><i class="fas fa-arrow-right me-2"></i> Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Excellence Section -->
    <section class="academics-section scroll-reveal py-5">
        <div class="container">
            <h2 class="section-title">Academic Excellence</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="achievement-card text-center">
                        <div class="achievement-icon">
                            <i class="fas fa-trophy fa-3x text-warning"></i>
                        </div>
                        <h3><span class="counter" data-target="100" data-suffix="%">0</span></h3>
                        <p>Board Results</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="achievement-card text-center">
                        <div class="achievement-icon">
                            <i class="fas fa-user-graduate fa-3x text-primary"></i>
                        </div>
                        <h3><span class="counter" data-target="50" data-suffix="+">0</span></h3>
                        <p>NDA Selections</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="achievement-card text-center">
                        <div class="achievement-icon">
                            <i class="fas fa-medal fa-3x text-success"></i>
                        </div>
                        <h3><span class="counter" data-target="200" data-suffix="+">0</span></h3>
                        <p>Olympiad Winners</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="achievement-card text-center">
                        <div class="achievement-icon">
                            <i class="fas fa-star fa-3x text-danger"></i>
                        </div>
                        <h3><span class="counter" data-target="95" data-suffix="%">0</span></h3>
                        <p>College Placements</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <!-- Why Choose Us Section -->
    <section class="why-us-section scroll-reveal py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Why Choose SIPS?</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="why-us-card">
                        <div class="why-us-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Academic Excellence</h4>
                        <p>Consistent 100% board results with majority scoring above 90%</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-us-card">
                        <div class="why-us-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4>Expert Faculty</h4>
                        <p>Highly qualified teachers with extensive experience in CBSE curriculum</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-us-card">
                        <div class="why-us-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Safety First</h4>
                        <p>24x7 CCTV surveillance and strict security protocols</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-us-card">
                        <div class="why-us-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h4>Holistic Development</h4>
                        <p>Focus on academic, physical, and emotional growth</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Life Gallery -->
    <section class="gallery-section scroll-reveal py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Student Life at SIPS</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://placehold.co/400x300/classroom.jpg" alt="Classroom Activities" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Smart Classrooms</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://placehold.co/400x300/sports-day.jpg" alt="Sports Day" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Sports Activities</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://placehold.co/400x300/cultural.jpg" alt="Cultural Events" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Cultural Events</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="pages/gallery.php" class="btn btn-primary">View More Photos</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section scroll-reveal py-5">
        <div class="container">
            <h2 class="section-title">What Parents Say</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left fa-2x text-primary mb-3"></i>
                            <p>"The school's focus on both academics and personality development has brought tremendous change in my child. The competitive exam preparation is excellent."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://placehold.co/60x60/parent1.jpg" alt="Parent" class="rounded-circle">
                            <div>
                                <h5>Rajesh Kumar</h5>
                                <p class="small">Parent of Class 12 Student</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left fa-2x text-primary mb-3"></i>
                            <p>"Teachers are highly qualified and caring. The school's infrastructure and facilities are world-class. My daughter loves the extracurricular activities."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://placehold.co/60x60/parent2.jpg" alt="Parent" class="rounded-circle">
                            <div>
                                <h5>Priya Sharma</h5>
                                <p class="small">Parent of Class 8 Student</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left fa-2x text-primary mb-3"></i>
                            <p>"The NDA preparation program is outstanding. The school's discipline and value system has helped shape my son's character remarkably."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://placehold.co/60x60/parent3.jpg" alt="Parent" class="rounded-circle">
                            <div>
                                <h5>Col. Suresh Singh</h5>
                                <p class="small">Parent of NDA Aspirant</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="pages/testimonials.php" class="btn btn-primary">Read More Testimonials</a>
            </div>
        </div>
    </section>

  
    <!-- Footer -->
<?php include 'includes/footer.php'; ?>
    <!-- Virtual Tour Modal -->
    <div class="modal fade" id="virtualTourModal" tabindex="-1" aria-labelledby="virtualTourModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="virtualTourModalLabel">Virtual Tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Virtual Tour of Sunrise International Public School" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="<?php echo $rootPath; ?>/school/public/js/main.js"></script>
</body>
</html>