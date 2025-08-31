<?php include 'includes/header.php'; ?>

<!-- Hero Section with Carousel -->
<section class="hero-carousel">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8cGhhcm1hY3l8ZW58MHx8MHx8&auto=format&fit=crop&w=1200&q=80'); background-position: center; background-size: cover;">
                <div class="carousel-caption">
                    <h1 data-aos="fade-up">Empowering Future Pharmacists Since 2023</h1>
                    <p data-aos="fade-up" data-aos-delay="200">Join our institution for quality education in pharmaceutical sciences</p>
                    <a href="#about" class="btn btn-primary btn-lg" data-aos="fade-up" data-aos-delay="400">Learn More</a>
                </div>
            </div>
            
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8cGhhcm1hY3l8ZW58MHx8MHx8&auto=format&fit=crop&w=1200&q=80'); background-position: center; background-size: cover;">
                <div class="carousel-caption">
                    <h1 data-aos="fade-up">State-of-the-Art Facilities</h1>
                    <p data-aos="fade-up" data-aos-delay="200">Experience learning in modern laboratories and classrooms</p>
                    <a href="#facilities" class="btn btn-primary btn-lg" data-aos="fade-up" data-aos-delay="400">View Facilities</a>
                </div>
            </div>
            
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8OHx8cGhhcm1hY3l8ZW58MHx8MHx8&auto=format&fit=crop&w=1200&q=80'); background-position: center; background-size: cover;">
                <div class="carousel-caption">
                    <h1 data-aos="fade-up">Admissions Open for 2023-24</h1>
                    <p data-aos="fade-up" data-aos-delay="200">Apply now for D.Pharm and B.Pharm courses</p>
                    <a href="#" class="btn btn-primary btn-lg" data-aos="fade-up" data-aos-delay="400">Apply Now</a>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h2 class="section-heading">Welcome to Sunrise College of Pharmacy</h2>
                <p>Established in 2023 under the prestigious Sunrise Edu Group, Sunrise College of Pharmacy is committed to excellence in pharmaceutical education, research, and practice.</p>
                <p>Our vision is to produce competent pharmacy professionals equipped with knowledge, skills, and ethical values to serve the healthcare needs of society and contribute to the advancement of pharmacy education and practice.</p>
                <p>At Sunrise College of Pharmacy, we believe in providing a balanced education that combines theoretical knowledge with practical skills, preparing students for successful careers in various fields of pharmacy including clinical, industrial, community, and research settings.</p>
                <a href="about.php" class="btn btn-primary mt-2">Learn More About Us</a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-image-container position-relative">
                    <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTF8fHBoYXJtYWN5JTIwZWR1Y2F0aW9ufGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="College Building" class="img-fluid rounded shadow">
                    <img src="https://images.unsplash.com/photo-1631549916768-4119b2e5f926?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTJ8fHBoYXJtYWN5JTIwc3R1ZGVudHN8ZW58MHx8MHx8&auto=format&fit=crop&w=300&q=60" alt="Pharmacy Students" class="img-fluid rounded shadow position-absolute" style="bottom: -30px; right: -30px; max-width: 50%; border: 5px solid #fff;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section id="courses" class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-heading" data-aos="fade-up">Our Courses</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="200">Explore our comprehensive pharmaceutical courses designed to prepare you for a successful career in pharmacy</p>
            </div>
        </div>
        
        <div class="row">
            <!-- D.Pharm Course -->
            <div class="col-lg-6 mb-4" data-aos="fade-up">
                <div class="course-card">
                    <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8cGhhcm1hY3klMjBlZHVjYXRpb258ZW58MHx8MHx8&auto=format&fit=crop&w=600&q=60" class="card-img-top" alt="D.Pharm Course">
                    <div class="card-body">
                        <h3 class="card-title">Diploma in Pharmacy (D.Pharm)</h3>
                        <div class="course-details mb-3">
                            <span class="me-3"><i class="far fa-clock me-1"></i> 2 Years</span>
                            <span class="me-3"><i class="far fa-calendar me-1"></i> Full Time</span>
                            <span><i class="fas fa-graduation-cap me-1"></i> 60 Seats</span>
                        </div>
                        <p class="card-text">A 2-year diploma course that provides fundamental knowledge and skills in pharmaceutical sciences. The course includes both theoretical learning and practical training in various aspects of pharmacy.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="dpharm.php" class="btn btn-outline-primary">View Course Details</a>
                            <span class="badge bg-primary">Admissions Open</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- B.Pharm Course -->
            <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="course-card">
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NHx8cGhhcm1hY3klMjBlZHVjYXRpb258ZW58MHx8MHx8&auto=format&fit=crop&w=600&q=60" class="card-img-top" alt="B.Pharm Course">
                    <div class="card-body">
                        <h3 class="card-title">Bachelor of Pharmacy (B.Pharm)</h3>
                        <div class="course-details mb-3">
                            <span class="me-3"><i class="far fa-clock me-1"></i> 4 Years</span>
                            <span class="me-3"><i class="far fa-calendar me-1"></i> Full Time</span>
                            <span><i class="fas fa-graduation-cap me-1"></i> 100 Seats</span>
                        </div>
                        <p class="card-text">A comprehensive 4-year undergraduate degree program that provides in-depth knowledge of pharmaceutical sciences, drug development, clinical pharmacy, and healthcare management.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="bpharm.php" class="btn btn-outline-primary">View Course Details</a>
                            <span class="badge bg-primary">Admissions Open</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section id="facilities" class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-heading" data-aos="fade-up">Our Facilities</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="200">Experience learning in our state-of-the-art facilities designed to provide hands-on training and research opportunities</p>
            </div>
        </div>
        
        <div class="row">
            <!-- Pharmaceutical Lab -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3>Pharmaceutical Labs</h3>
                    <p>Fully equipped laboratories for pharmaceutics, pharmacology, pharmacognosy, and pharmaceutical chemistry with modern instruments and equipment.</p>
                </div>
            </div>
            
            <!-- Machine Room -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Machine Room</h3>
                    <p>Industrial-scale pharmaceutical machinery for practical training in pharmaceutical manufacturing processes and techniques.</p>
                </div>
            </div>
            
            <!-- Library -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Library & Resource Center</h3>
                    <p>Well-stocked library with extensive collection of books, journals, and digital resources related to pharmaceutical sciences and healthcare.</p>
                </div>
            </div>
            
            <!-- Computer Lab -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3>Computer Lab</h3>
                    <p>Modern computer laboratory with high-speed internet access and specialized software for pharmacy education and research.</p>
                </div>
            </div>
            
            <!-- Seminar Hall -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Seminar Hall</h3>
                    <p>Well-equipped seminar hall with audio-visual facilities for conducting seminars, workshops, and guest lectures.</p>
                </div>
            </div>
            
            <!-- Medicinal Garden -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Medicinal Plant Garden</h3>
                    <p>Specially maintained garden with various medicinal plants for practical study and research in pharmacognosy and natural products.</p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="facilities.php" class="btn btn-primary btn-lg" data-aos="fade-up">View All Facilities</a>
        </div>
    </div>
</section>

<!-- Stats Counter Section -->
<section class="counter-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-box" data-aos="fade-up">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div class="counter-number" data-target="150">0</div>
                    <div class="counter-label">Students</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-box" data-aos="fade-up" data-aos-delay="100">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-user-tie fa-2x"></i>
                    </div>
                    <div class="counter-number" data-target="25">0</div>
                    <div class="counter-label">Faculty Members</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-box" data-aos="fade-up" data-aos-delay="200">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-flask fa-2x"></i>
                    </div>
                    <div class="counter-number" data-target="8">0</div>
                    <div class="counter-label">Laboratories</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="counter-box" data-aos="fade-up" data-aos-delay="300">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-handshake fa-2x"></i>
                    </div>
                    <div class="counter-number" data-target="15">0</div>
                    <div class="counter-label">Industry Partners</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-heading" data-aos="fade-up">Why Choose Us</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="200">Key differentiators that make Sunrise College of Pharmacy the right choice for your pharmaceutical education</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-medal text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Quality Education</h4>
                        <p>Comprehensive curriculum designed as per the latest industry standards and regulatory requirements.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-chalkboard-teacher text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Experienced Faculty</h4>
                        <p>Learn from highly qualified and experienced faculty members with expertise in various domains of pharmacy.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-flask text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Modern Infrastructure</h4>
                        <p>State-of-the-art laboratories, classrooms, library, and other facilities to enhance the learning experience.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-industry text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Industry Connections</h4>
                        <p>Strong industry partnerships for internships, placements, and exposure to real-world pharmaceutical environments.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-hands-helping text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Mentorship Program</h4>
                        <p>Personalized mentorship to guide students in academics, career planning, and personal development.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary p-3 d-inline-flex mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-laptop-code text-white fa-2x m-auto"></i>
                        </div>
                        <h4>Technology Integration</h4>
                        <p>Integration of modern technologies and digital tools in teaching, learning, and administrative processes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9 mb-4 mb-lg-0">
                <h2 data-aos="fade-right">Ready to Begin Your Journey in Pharmacy?</h2>
                <p class="lead mb-0" data-aos="fade-right" data-aos-delay="100">Applications for the 2023-24 academic session are now open. Apply today to secure your spot.</p>
            </div>
            <div class="col-lg-3 text-lg-end" data-aos="fade-left">
                <a href="#" class="btn btn-light btn-lg">Apply Now</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>