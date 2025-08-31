<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore our comprehensive courses at Surnise Career Academy - IIT-JEE, NEET, Foundation and Olympiad preparation for students from class 6th to 12th">
    <meta name="keywords" content="IIT-JEE coaching, NEET preparation course, Foundation classes, Olympiad training, Best coaching for JEE in Sikar, NEET coaching in Rajasthan">
    <title>Courses Offered - Surnise Career Academy</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
   
     <!-- Navigation Bar -->
    <?php include 'includes/nav.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 data-aos="fade-up">Our Courses</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Courses Offered</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Courses Filter -->
    <section class="courses-filter-section">
        <div class="container">
            <div class="course-filter-buttons text-center mb-5" data-aos="fade-up">
                <button class="btn btn-outline-primary course-filter-btn active" data-filter="all">All Courses</button>
                <button class="btn btn-outline-primary course-filter-btn" data-filter="jee">JEE Courses</button>
                <button class="btn btn-outline-primary course-filter-btn" data-filter="neet">NEET Courses</button>
                <button class="btn btn-outline-primary course-filter-btn" data-filter="foundation">Foundation</button>
                <button class="btn btn-outline-primary course-filter-btn" data-filter="olympiad">Olympiads</button>
            </div>
            
            <div class="row">
                <!-- JEE Courses -->
                <div class="col-lg-4 col-md-6 mb-4 course-item jee" id="jee">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="100">
                        <img src="/images/JEEAdvanced.jpg" alt="JEE Advanced Preparation" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">JEE Advanced</span>
                            <h3 class="course-title">Two-Year JEE Advanced Program</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 11th students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 2 years</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 25-30 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Regular Tests & Assessments</div>
                            </div>
                            <p>Comprehensive preparation for JEE Advanced with in-depth coverage of Physics, Chemistry, and Mathematics. Focus on developing problem-solving skills and conceptual clarity.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item jee">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="200">
                        <img src="/images/JEEMain.jpg" alt="JEE Main Preparation" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">JEE Main</span>
                            <h3 class="course-title">One-Year JEE Main Intensive</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 12th students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 1 year</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 20-25 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Mock Tests & Analysis</div>
                            </div>
                            <p>Focused program for JEE Main with extensive practice sessions, test series, and personalized mentoring to ensure optimal performance.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item jee">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="300">
                        <img src="/images/JEE.jpg" alt="JEE Crash Course" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">JEE Crash Course</span>
                            <h3 class="course-title">JEE Crash Course</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 12th completed</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 3-4 months</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 30-35 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Intensive Practice</div>
                            </div>
                            <p>Last-minute intensive preparation program with focus on important topics, problem-solving techniques, and exam strategies for JEE Main & Advanced.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>

                <!-- NEET Courses -->
                <div class="col-lg-4 col-md-6 mb-4 course-item neet" id="neet">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="100">
                        <img src="/images/NEETPreparation.jpg" alt="NEET Preparation" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">NEET</span>
                            <h3 class="course-title">Two-Year NEET Program</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 11th students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 2 years</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 25-30 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> NCERT Focus</div>
                            </div>
                            <p>Comprehensive preparation for NEET with detailed coverage of Biology, Physics, and Chemistry. Special emphasis on NCERT concepts and application-based questions.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item neet">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="200">
                        <img src="/images/NEETIntensive.jpg" alt="NEET Intensive" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">NEET</span>
                            <h3 class="course-title">One-Year NEET Intensive</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 12th students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 1 year</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 20-25 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Regular Tests</div>
                            </div>
                            <p>Focused program for NEET aspirants with strategic preparation approach, regular assessments, and personalized attention for maximum score improvement.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item neet">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="300">
                        <img src="/images/NEET.jpg" alt="NEET Crash Course" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">NEET Crash Course</span>
                            <h3 class="course-title">NEET Crash Course</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 12th completed</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 3-4 months</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 30-35 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Topic-wise Tests</div>
                            </div>
                            <p>Intensive revision-oriented program for NEET covering high-yield topics, previous years' questions analysis, and exam-taking strategies.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>

                <!-- Foundation Courses -->
                <div class="col-lg-4 col-md-6 mb-4 course-item foundation" id="foundation">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="100">
                        <img src="/images/JuniorFoundationCourse.jpg" alt="Junior Foundation Course" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">Foundation</span>
                            <h3 class="course-title">Junior Foundation Program</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 6-8 students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: Academic Year</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 12-15 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Logical Thinking Development</div>
                            </div>
                            <p>Early foundation program focusing on developing analytical thinking, mathematical aptitude, and scientific temperament for future competitive exams.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item foundation">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="200">
                        <img src="/images/SeniorFoundationCourse.jpg" alt="Senior Foundation Course" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">Foundation</span>
                            <h3 class="course-title">Senior Foundation Program</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 9-10 students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: Academic Year</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 15-18 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Board & Competition Focus</div>
                            </div>
                            <p>Integrated program preparing students for board exams while building strong foundation for future JEE/NEET preparation with conceptual clarity.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>

                <!-- Olympiad Courses -->
                <div class="col-lg-4 col-md-6 mb-4 course-item olympiad" id="olympiad">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="300">
                        <img src="/images/OlympiadTraining.jpg" alt="Olympiad Training" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">Olympiad</span>
                            <h3 class="course-title">Olympiad Training Program</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 8-12 students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: 6 months</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 8-10 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Advanced Problem Solving</div>
                            </div>
                            <p>Specialized training for various Olympiads (Mathematics, Physics, Chemistry, Biology, Astronomy) with advanced concepts and international-level problem solving.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 course-item olympiad">
                    <div class="course-card" data-aos="fade-up" data-aos-delay="400">
                        <img src="/images/KVPYNTSE.jpg" alt="KVPY NTSE Preparation" class="course-img">
                        <div class="course-content">
                            <span class="course-tag">Scholarships</span>
                            <h3 class="course-title">KVPY & NTSE Preparation</h3>
                            <div class="course-details">
                                <div class="course-detail"><i class="fas fa-user-graduate"></i> For Class 10-12 students</div>
                                <div class="course-detail"><i class="fas fa-calendar"></i> Duration: Based on exam</div>
                                <div class="course-detail"><i class="fas fa-clock"></i> 6-8 hours/week</div>
                                <div class="course-detail"><i class="fas fa-chalkboard-teacher"></i> Reasoning & Aptitude Training</div>
                            </div>
                            <p>Focused preparation for prestigious national-level scholarships like KVPY and NTSE with specialized training for aptitude, reasoning, and subject knowledge.</p>
                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Features -->
    <section class="course-features-section bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Our Course Features</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">What makes our programs stand out from the rest</p>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-box-alt text-center">
                        <div class="feature-icon-alt">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3>Comprehensive Study Material</h3>
                        <p>Well-researched, concept-focused content with examples and practice questions</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-box-alt text-center">
                        <div class="feature-icon-alt">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3>Regular Testing & Analysis</h3>
                        <p>Weekly tests with detailed performance analysis and improvement strategies</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-box-alt text-center">
                        <div class="feature-icon-alt">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Personal Mentorship</h3>
                        <p>One-on-one mentoring sessions with faculty to address individual concerns</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-box-alt text-center">
                        <div class="feature-icon-alt">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3>Digital Learning Support</h3>
                        <p>Access to online resources, video lectures, and practice tests</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="footer-title">Surnise Career Academy</h3>
                    <p class="footer-about">A premier coaching division under Sunrise Edu Hub preparing students for IIT-JEE, NEET, NTSE, KVPY, Olympiads, and other competitive exams.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 col-6 mb-4 mb-md-0">
                    <h4 class="footer-subtitle">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="faculty.php">Faculty</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 col-6 mb-4 mb-md-0">
                    <h4 class="footer-subtitle">Programs</h4>
                    <ul class="footer-links">
                        <li><a href="courses.php#jee">IIT-JEE Preparation</a></li>
                        <li><a href="courses.php#neet">NEET Preparation</a></li>
                        <li><a href="courses.php#foundation">Foundation Courses</a></li>
                        <li><a href="courses.php#olympiad">Olympiad Training</a></li>
                        <li><a href="courses.php#boards">Board Exam Preparation</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h4 class="footer-subtitle">Contact Information</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> Sunrise Educational Complex, Sikar Road, Rajasthan, India</li>
                        <li><i class="fas fa-phone"></i> +91 9876543210</li>
                        <li><i class="fas fa-envelope"></i> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="751c1b131a3506001b071c0610131a001b1114011c1a1b5b1011005b1c1b">[email&#160;protected]</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; 2023 Surnise Career Academy. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

    <!-- Bootstrap 5 JS with Popper -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Custom JavaScript -->
    <script src="./js/script.js"></script>
</body>

</html>