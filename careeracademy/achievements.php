<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Achievements at Surnise Career Academy - Our top rankers in IIT-JEE, NEET and other competitive exams">
    <meta name="keywords" content="IIT-JEE toppers, NEET top rankers, Sunrise Foundation success stories, Best coaching results Sikar, JEE Advanced rank holders">
    <title>Student Achievements - Surnise Career Academy</title>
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
            <h1 data-aos="fade-up">Student Achievements</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student Achievements</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Achievement Intro -->
    <section class="achievement-intro">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title">Our Success Stories</h2>
                    <div class="section-separator"></div>
                    <p class="mb-4">Surnise Career Academy has a consistent track record of producing top rankers in various competitive exams like IIT-JEE, NEET, NTSE, and Olympiads. Our students' achievements are a testament to our teaching methodology, faculty excellence, and student dedication.</p>
                    <p class="mb-4">Here, we proudly showcase some of our outstanding achievers who have made us proud with their remarkable performances in different competitive exams over the years.</p>
                    <div class="achievement-stats">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="stat-box-alt">
                                    <h3>150+</h3>
                                    <p>IIT Selections<br>(2023)</p>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="stat-box-alt">
                                    <h3>200+</h3>
                                    <p>Medical College<br>Admissions (2023)</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box-alt">
                                    <h3>18</h3>
                                    <p>Top 500 JEE<br>Advanced Ranks</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box-alt">
                                    <h3>23</h3>
                                    <p>Top 500<br>NEET Ranks</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="achievement-highlight-box">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="./images/achiever-group.jpg" alt="Sunrise Foundation Top Achievers" class="img-fluid rounded mb-4">
                            </div>
                            <div class="col-md-6">
                                <div class="achievement-quote">
                                    <i class="fas fa-quote-left"></i>
                                    <p>Success is not final, failure is not fatal: It is the courage to continue that counts.</p>
                                    <small>- Winston Churchill</small>
                                </div>
                                <p class="mt-3">This philosophy guides our approach at Surnise Career Academy, where we nurture not just academic excellence but also character and resilience.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JEE Advanced Toppers -->
    <section class="jee-achievers-section bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">JEE Advanced Top Rankers</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Our outstanding performers in IIT-JEE Advanced</p>
            
            <div class="achievements-filter text-center mb-4" data-aos="fade-up" data-aos-delay="200">
                <button class="btn btn-outline-primary achievement-filter-btn active" data-filter="all">All Years</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2023">2023</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2022">2022</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2021">2021</button>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2023" data-aos="fade-up" data-aos-delay="100">
                    <div class="achievement-card">
                        <img src="./images/jee-topper1.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Rohan Sharma</h3>
                            <p class="achievement-rank">AIR 42 | JEE Advanced 2023</p>
                            <p class="achievement-details">Admitted to IIT Bombay, Computer Science Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The problem-solving approach at Sunrise Foundation was key to my success."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2023" data-aos="fade-up" data-aos-delay="200">
                    <div class="achievement-card">
                        <img src="./images/jee-topper2.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Priya Patel</h3>
                            <p class="achievement-rank">AIR 98 | JEE Advanced 2023</p>
                            <p class="achievement-details">Admitted to IIT Delhi, Electrical Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"Regular mock tests and expert guidance helped me identify and improve my weak areas."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2023" data-aos="fade-up" data-aos-delay="300">
                    <div class="achievement-card">
                        <img src="./images/jee-topper3.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Amit Kumar</h3>
                            <p class="achievement-rank">AIR 156 | JEE Advanced 2023</p>
                            <p class="achievement-details">Admitted to IIT Madras, Mechanical Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The faculty's support and structured curriculum were instrumental in my success."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2022" data-aos="fade-up" data-aos-delay="100">
                    <div class="achievement-card">
                        <img src="./images/jee-topper4.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Rahul Singh</h3>
                            <p class="achievement-rank">AIR 67 | JEE Advanced 2022</p>
                            <p class="achievement-details">Admitted to IIT Bombay, Computer Science Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The conceptual clarity I developed at Sunrise Foundation was the key to cracking JEE."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2022" data-aos="fade-up" data-aos-delay="200">
                    <div class="achievement-card">
                        <img src="./images/jee-topper5.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Sneha Gupta</h3>
                            <p class="achievement-rank">AIR 125 | JEE Advanced 2022</p>
                            <p class="achievement-details">Admitted to IIT Delhi, Computer Science Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The mentorship and personal attention helped me overcome challenges and excel."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item 2021" data-aos="fade-up" data-aos-delay="300">
                    <div class="achievement-card">
                        <img src="./images/jee-topper6.jpg" alt="JEE Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Vikram Yadav</h3>
                            <p class="achievement-rank">AIR 87 | JEE Advanced 2021</p>
                            <p class="achievement-details">Admitted to IIT Kanpur, Electrical Engineering</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The study material and test series at Sunrise Foundation were excellent for JEE preparation."</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEET Toppers -->
    <section class="neet-achievers-section">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">NEET Top Rankers</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Our outstanding performers in NEET</p>
            
            <div class="achievements-filter text-center mb-4" data-aos="fade-up" data-aos-delay="200">
                <button class="btn btn-outline-primary achievement-filter-btn active" data-filter="all-neet">All Years</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2023-neet">2023</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2022-neet">2022</button>
                <button class="btn btn-outline-primary achievement-filter-btn" data-filter="2021-neet">2021</button>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 achievement-item-neet 2023-neet" data-aos="fade-up" data-aos-delay="100">
                    <div class="achievement-card">
                        <img src="./images/neet-topper1.jpg" alt="NEET Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Ananya Sharma</h3>
                            <p class="achievement-rank">AIR 56 | NEET 2023</p>
                            <p class="achievement-details">Admitted to AIIMS Delhi</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The focus on NCERT and additional resources for Biology helped me excel in NEET."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item-neet 2023-neet" data-aos="fade-up" data-aos-delay="200">
                    <div class="achievement-card">
                        <img src="./images/neet-topper2.jpg" alt="NEET Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Rajiv Kumar</h3>
                            <p class="achievement-rank">AIR 112 | NEET 2023</p>
                            <p class="achievement-details">Admitted to AIIMS Delhi</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"Regular practice tests and comprehensive study material were crucial for my success."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item-neet 2022-neet" data-aos="fade-up" data-aos-delay="300">
                    <div class="achievement-card">
                        <img src="./images/neet-topper3.jpg" alt="NEET Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Meera Agarwal</h3>
                            <p class="achievement-rank">AIR 78 | NEET 2022</p>
                            <p class="achievement-details">Admitted to AIIMS Delhi</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The conceptual teaching approach and clinical correlations helped me understand Biology better."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item-neet 2022-neet" data-aos="fade-up" data-aos-delay="400">
                    <div class="achievement-card">
                        <img src="./images/neet-topper4.jpg" alt="NEET Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Arjun Verma</h3>
                            <p class="achievement-rank">AIR 145 | NEET 2022</p>
                            <p class="achievement-details">Admitted to JIPMER Puducherry</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The dedicated faculty and personalized doubt-clearing sessions were invaluable."</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 achievement-item-neet 2021-neet" data-aos="fade-up" data-aos-delay="500">
                    <div class="achievement-card">
                        <img src="./images/neet-topper5.jpg" alt="NEET Topper" class="achievement-img">
                        <div class="achievement-content">
                            <h3 class="achievement-name">Sanya Kapoor</h3>
                            <p class="achievement-rank">AIR 98 | NEET 2021</p>
                            <p class="achievement-details">Admitted to AIIMS Delhi</p>
                            <div class="achievement-quote">
                                <i class="fas fa-quote-left fa-sm"></i>
                                <span>"The extensive test series and analysis sessions at Sunrise Foundation were game-changers."</span>
                            </div>
                        </div>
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
                        <li><i class="fas fa-envelope"></i> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="dab3b4bcb59aa9afb4a8b3a9bfbcb5afb4bebbaeb3b5b4f4bfbeaff4b3b4">[email&#160;protected]</a></li>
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