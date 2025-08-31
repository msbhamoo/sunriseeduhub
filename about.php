<!-- Navigation Bar -->
     <?php
$page_title = "Our Journey - Sunrise Edu Group";
$page_description = "From a humble beginning in Sikar to becoming a leading educational institution, discover the inspiring 15-year journey of Sunrise Edu Group.";
$current_page = 'about.php';
require_once 'includes/header.php';
?>

<style>
/* Custom Styles for About Page */
.bg-gradient-sunrise {
    background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
    position: relative;
    overflow: hidden;
}

.sunrise-rays {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at center, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 60%);
    animation: rotate 60s infinite linear;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.story-path {
    position: absolute;
    left: 50%;
    top: 0;
    height: 100%;
    width: 2px;
    background: linear-gradient(to bottom, 
        transparent 0%,
        rgba(255,126,95,0.2) 10%,
        rgba(255,126,95,1) 50%,
        rgba(255,126,95,0.2) 90%,
        transparent 100%
    );
    transform: translateX(-50%);
}

.story-dot {
    width: 20px;
    height: 20px;
    background: #ff7e5f;
    border: 4px solid #fff;
    border-radius: 50%;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    box-shadow: 0 0 15px rgba(255,126,95,0.5);
}

.story-content {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease-out;
}

.story-content.active {
    opacity: 1;
    transform: translateY(0);
}

.parallax-bg {
    background-attachment: fixed;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
}

.counter-wrapper {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.timeline-year {
    color: #ff7e5f;
    font-size: 3rem;
    font-weight: bold;
    opacity: 0.2;
    position: absolute;
    top: -20px;
    left: -20px;
    z-index: 0;
}

.bg-primary-soft {
    background-color: rgba(13, 110, 253, 0.1);
}

.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
}

.bg-warning-soft {
    background-color: rgba(255, 193, 7, 0.1);
}

.bg-info-soft {
    background-color: rgba(13, 202, 240, 0.1);
}

.bg-danger-soft {
    background-color: rgba(220, 53, 69, 0.1);
}

.institution-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.institution-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
}

.leader-card {
    transition: transform 0.3s ease;
}

.leader-card:hover {
    transform: translateY(-5px);
}

.leader-image-wrapper {
    position: relative;
    display: inline-block;
}

.leader-badge {
    position: absolute;
    bottom: 0;
    right: 0;
    transform: translate(20%, 50%);
}

.feature-list .feature-item {
    transition: transform 0.3s ease;
}

.feature-list .feature-item:hover {
    transform: translateX(10px);
}

.stats-card {
    z-index: 1;
}

/* Animation Delay Utilities */
.animate__delay-1s {
    animation-delay: 1s;
}

.animate__delay-2s {
    animation-delay: 2s;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: var(--bs-primary);
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: #1a237e;
}

/* Smooth Scroll Behavior */
html {
    scroll-behavior: smooth;
}

/* Custom Badge Styles */
.badge {
    padding: 0.5em 1em;
    font-weight: 500;
}

/* Custom Card Shadows */
.shadow-sm {
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}

/* Hover Effects */
.social-links a {
    transition: color 0.3s ease;
}

.social-links a:hover {
    color: var(--bs-primary) !important;
}
</style>

    <!-- Hero Section -->
    <section class="hero-section bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">Since 2009</span>
                    <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInUp">Where Every Sunrise Sparks a New Dream</h1>
                    <p class="lead mb-4 animate__animated animate__fadeInUp animate__delay-1s">Since 2009, we've stood as a pillar of trust, excellence, and transformation in the heart of Nechhwa, Sikar. What started as a single institution with a bold dream has now evolved into a dynamic educational ecosystem—empowering thousands of students across diverse academic streams.</p>
                    <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                        <a href="#our-journey" class="btn btn-light btn-lg">Explore Our Journey</a>
                        <a href="#leadership" class="btn btn-outline-light btn-lg">Meet Our Visionaries</a>
                    </div>
                </div>
                <div class="col-lg-6 position-relative">
                    <div class="hero-image-wrapper animate__animated animate__fadeInRight animate__delay-1s">
                        <img src="<?php echo $rootPath; ?>/assets/images/campus-main.jpg" alt="Our Campus" class="img-fluid rounded-4 shadow-lg">
                        <div class="stats-card bg-white p-4 rounded-4 shadow-lg position-absolute" style="right: -20px; bottom: -20px">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-warning-soft rounded-circle p-3 me-3">
                                    <i class="fas fa-sun text-warning fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0 text-primary counter" data-count="15">15+</h3>
                                    <p class="mb-0 text-muted">Years of Excellence</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Institutions -->
    <section id="our-institutions" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Our Ecosystem</span>
                <h2 class="section-title mb-4">Four Pillars of Excellence</h2>
                <p class="lead text-muted">A comprehensive educational ecosystem nurturing diverse aspirations</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 institution-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-primary-soft rounded-circle p-3 me-3">
                                    <i class="fas fa-school text-primary fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Sunrise International Public School</h4>
                            </div>
                            <p class="card-text">CBSE affiliated institution offering excellence from Nursery to 12th with integrated coaching for:</p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-primary-soft text-primary">SAINIK</span>
                                <span class="badge bg-primary-soft text-primary">NDA</span>
                                <span class="badge bg-primary-soft text-primary">RIMC</span>
                                <span class="badge bg-primary-soft text-primary">Navodaya</span>
                                <span class="badge bg-primary-soft text-primary">Olympiads</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 institution-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-success-soft rounded-circle p-3 me-3">
                                    <i class="fas fa-graduation-cap text-success fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">College for Higher Studies</h4>
                            </div>
                            <p class="card-text">Comprehensive undergraduate programs focused on academic excellence and career readiness:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-success-soft text-success">B.A. Programs</span>
                                <span class="badge bg-success-soft text-success">B.Sc. Programs</span>
                                <span class="badge bg-success-soft text-success">Career Guidance</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 institution-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-danger-soft rounded-circle p-3 me-3">
                                    <i class="fas fa-pills text-danger fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">College of Pharmacy <span class="badge bg-danger text-white ms-2">Est. 2023</span></h4>
                            </div>
                            <p class="card-text">A new-age pharmacy institute committed to healthcare education excellence, equipped with modern laboratories and industry connections.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 institution-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-info-soft rounded-circle p-3 me-3">
                                    <i class="fas fa-bullseye text-info fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Career Academy <span class="badge bg-info text-white ms-2">Est. 2025</span></h4>
                            </div>
                            <p class="card-text">Premier coaching hub preparing students for:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-info-soft text-info">IIT-JEE</span>
                                <span class="badge bg-info-soft text-info">NEET</span>
                                <span class="badge bg-info-soft text-info">NTSE</span>
                                <span class="badge bg-info-soft text-info">KVPY</span>
                                <span class="badge bg-info-soft text-info">Olympiads</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Introduction -->
    <section id="our-journey" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">What Sets Us Apart</span>
                    <h2 class="section-title mb-4">A Legacy of Excellence</h2>
                    <div class="feature-list">
                        <div class="feature-item d-flex align-items-center mb-3">
                            <div class="icon-box bg-primary-soft rounded-circle p-2 me-3">
                                <i class="fas fa-check text-primary"></i>
                            </div>
                            <p class="mb-0">Over 15 years of educational legacy</p>
                        </div>
                        <div class="feature-item d-flex align-items-center mb-3">
                            <div class="icon-box bg-primary-soft rounded-circle p-2 me-3">
                                <i class="fas fa-check text-primary"></i>
                            </div>
                            <p class="mb-0">Seamless integration of academics + competitive coaching</p>
                        </div>
                        <div class="feature-item d-flex align-items-center mb-3">
                            <div class="icon-box bg-primary-soft rounded-circle p-2 me-3">
                                <i class="fas fa-check text-primary"></i>
                            </div>
                            <p class="mb-0">Smart classrooms, digital labs, libraries & hostels</p>
                        </div>
                        <div class="feature-item d-flex align-items-center mb-3">
                            <div class="icon-box bg-primary-soft rounded-circle p-2 me-3">
                                <i class="fas fa-check text-primary"></i>
                            </div>
                            <p class="mb-0">Rural roots, national dreams</p>
                        </div>
                        <div class="feature-item d-flex align-items-center">
                            <div class="icon-box bg-primary-soft rounded-circle p-2 me-3">
                                <i class="fas fa-check text-primary"></i>
                            </div>
                            <p class="mb-0">Focus on values, ethics, and leadership</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="<?php echo $rootPath; ?>/assets/images/campus-aerial.jpg" alt="Our Campus" class="img-fluid rounded-4 shadow-lg">
                        <div class="play-button position-absolute top-50 start-50 translate-middle">
                            <a href="#" class="btn btn-primary btn-lg rounded-circle" data-bs-toggle="modal" data-bs-target="#campusVideoModal">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision, Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Foundation</h2>
                <p class="section-subtitle">The principles that guide everything we do</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fas fa-eye text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Our Vision</h4>
                        <p>To be the leading educational institution in Rajasthan, nurturing innovative minds that contribute positively to society while preserving cultural values and promoting global citizenship.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fas fa-bullseye text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Our Mission</h4>
                        <p>To provide holistic education that develops intellectual curiosity, critical thinking, and moral values, preparing students to excel in their chosen fields and become responsible citizens.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fas fa-heart text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Our Values</h4>
                        <p>Excellence, Integrity, Innovation, Inclusivity, and Respect for all. These core values shape our teaching methodology, student interactions, and institutional culture.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Team -->
    <section id="leadership" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Leadership That Inspires</span>
                <h2 class="section-title">Visionary Minds Behind Our Success</h2>
                <p class="lead text-muted">With a team of 150+ dedicated faculty members, Sunrise stands not just as an institution—but as a movement of learning, discipline, and self-belief.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center border-0 shadow-sm h-100 leader-card">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4 leader-image-wrapper">
                                <img src="<?php echo $rootPath; ?>/assets/images/leaders/chairman.jpg" alt="Chairman" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                                <div class="leader-badge position-absolute">
                                    <span class="badge bg-primary">Chairman</span>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-1">Mr. B. L. Bhamu</h5>
                            <p class="text-muted mb-3">Visionary Leader</p>
                            <p class="small">Guiding Sunrise Edu Group with wisdom and foresight, transforming educational landscapes in Rajasthan.</p>
                            <div class="social-links mt-3">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center border-0 shadow-sm h-100 leader-card">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4 leader-image-wrapper">
                                <img src="<?php echo $rootPath; ?>/assets/images/leaders/director.jpg" alt="Director" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                                <div class="leader-badge position-absolute">
                                    <span class="badge bg-success">Director</span>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-1">Mr. Nandkishor Bhamu</h5>
                            <p class="text-muted mb-3">Strategic Director</p>
                            <p class="small">Driving innovation and excellence in education through strategic leadership and vision.</p>
                            <div class="social-links mt-3">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center border-0 shadow-sm h-100 leader-card">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4 leader-image-wrapper">
                                <img src="<?php echo $rootPath; ?>/assets/images/leaders/secretary.jpg" alt="Secretary" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                                <div class="leader-badge position-absolute">
                                    <span class="badge bg-info">Secretary</span>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-1">Mr. Prabhu Dhayal</h5>
                            <p class="text-muted mb-3">Administrative Leader</p>
                            <p class="small">Ensuring smooth operations and maintaining high standards across all institutions.</p>
                            <div class="social-links mt-3">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center border-0 shadow-sm h-100 leader-card">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4 leader-image-wrapper">
                                <img src="<?php echo $rootPath; ?>/assets/images/leaders/principal.jpg" alt="Principal" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                                <div class="leader-badge position-absolute">
                                    <span class="badge bg-warning">Principal</span>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-1">Mr. Jhabar Singh</h5>
                            <p class="text-muted mb-3">Academic Leader</p>
                            <p class="small">Leading academic excellence and student development with dedication and expertise.</p>
                            <div class="social-links mt-3">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Milestones -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-white">Our Journey Milestones</h2>
                <p class="lead">Key achievements that define our growth</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="milestone-year display-4 fw-bold mb-2">2009</div>
                        <h5>Foundation</h5>
                        <p>Sunrise International Public School established with 50 students</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="milestone-year display-4 fw-bold mb-2">2015</div>
                        <h5>CBSE Affiliation</h5>
                        <p>Received CBSE affiliation for classes I-XII</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="milestone-year display-4 fw-bold mb-2">2021</div>
                        <h5>College Launch</h5>
                        <p>Started higher education with undergraduate programs</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="milestone-year display-4 fw-bold mb-2">2023</div>
                        <h5>Pharmacy College</h5>
                        <p>Launched professional pharmacy education courses</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards & Recognition -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Awards & Recognition</h2>
                <p class="section-subtitle">Acknowledgments of our educational excellence</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-trophy text-warning fs-1 mb-3"></i>
                            <h5 class="fw-bold">Best School Award 2024</h5>
                            <p class="text-muted">Rajasthan Education Excellence Awards</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-medal text-primary fs-1 mb-3"></i>
                            <h5 class="fw-bold">CBSE Excellence Award</h5>
                            <p class="text-muted">Outstanding Academic Performance 2023</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-star text-success fs-1 mb-3"></i>
                            <h5 class="fw-bold">Quality Education Award</h5>
                            <p class="text-muted">Sikar District Education Board 2023</p>
                        </div>
                    </div>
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
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-warning mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="home.html" class="text-light-50 text-decoration-none">Home</a></li>
                        <li><a href="about.html" class="text-light-50 text-decoration-none">About Us</a></li>
                        <li><a href="institutions.html" class="text-light-50 text-decoration-none">Institutions</a></li>
                        <li><a href="admissions.html" class="text-light-50 text-decoration-none">Admissions</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-warning mb-3">Academics</h6>
                    <ul class="list-unstyled">
                        <li><a href="achievements.html" class="text-light-50 text-decoration-none">Achievements</a></li>
                        <li><a href="resources.html" class="text-light-50 text-decoration-none">Resources</a></li>
                        <li><a href="#" class="text-light-50 text-decoration-none">Faculty</a></li>
                        <li><a href="#" class="text-light-50 text-decoration-none">Facilities</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h6 class="text-warning mb-3">Contact Info</h6>
                    <div class="contact-info">
                        <p class="text-light-50 mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Necchwa, Sikar, Rajasthan 332025
                        </p>
                        <p class="text-light-50 mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +91 98765 43210
                        </p>
                        <p class="text-light-50 mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            admissions@sunriseeduhub.com
                        </p>
                        <p class="text-light-50 mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Mon - Sat: 8:00 AM - 6:00 PM
                        </p>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 bg-secondary">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light-50 mb-0">&copy; 2025 Sunrise Edu Group. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-light-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Campus Video Modal -->
    <div class="modal fade" id="campusVideoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="about:blank" data-src="https://www.youtube.com/embed/YOUR_VIDEO_ID" title="Campus Tour" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <script>
        // Counter Animation
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-count'));
            const duration = 2000;
            let start = 0;
            const increment = target / (duration / 16);
            
            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(start) + '+';
                }
            }, 16);
        }

        // Scroll Animation Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('counter')) {
                        animateCounter(entry.target);
                    } else {
                        entry.target.classList.add('animate__animated', entry.target.dataset.animation);
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        // Observe elements
        document.addEventListener('DOMContentLoaded', () => {
            // Observe counters
            document.querySelectorAll('.counter').forEach(counter => {
                observer.observe(counter);
            });

            // Observe animated elements
            document.querySelectorAll('[data-animation]').forEach(element => {
                observer.observe(element);
            });

            // Handle video modal
            const videoModal = document.getElementById('campusVideoModal');
            if (videoModal) {
                videoModal.addEventListener('show.bs.modal', function () {
                    const iframe = this.querySelector('iframe');
                    iframe.src = iframe.dataset.src;
                });

                videoModal.addEventListener('hide.bs.modal', function () {
                    const iframe = this.querySelector('iframe');
                    iframe.src = 'about:blank';
                });
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>