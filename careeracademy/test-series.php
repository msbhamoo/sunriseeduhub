<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Comprehensive test series for IIT-JEE, NEET and other competitive exams at Surnise Career Academy - Practice with regular mock tests for better exam preparation">
    <meta name="keywords" content="IIT-JEE test series, NEET mock tests, Online test series, Competitive exam practice tests, Surnise Career Academy mock tests">
    <title>Test Series - Surnise Career Academy</title>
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
            <h1 data-aos="fade-up">Test Series</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Test Series</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Test Series Intro -->
    <section class="test-series-intro">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title">Practice Makes Perfect</h2>
                    <div class="section-separator"></div>
                    <p class="mb-4">Regular testing is a crucial component of successful exam preparation. At Surnise Career Academy, we offer comprehensive test series designed to simulate the actual examination environment and help students develop effective exam strategies.</p>
                    <p class="mb-4">Our test series are meticulously designed by our experienced faculty to cover all aspects of the syllabus, with varying difficulty levels to ensure gradual skill development. Each test is followed by detailed performance analysis and personalized feedback.</p>
                    <div class="test-series-features">
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Exam Pattern Simulation</h4>
                                <p>Tests designed to match the latest examination pattern and question types</p>
                            </div>
                        </div>
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Detailed Analysis</h4>
                                <p>Comprehensive performance analytics with subject-wise and topic-wise feedback</p>
                            </div>
                        </div>
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="feature-text">
                                <h4>All-India Ranking</h4>
                                <p>Compare your performance with students across the country</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="test-series-image">
                        <img src="./images/test-series-hero.jpg" alt="Sunrise Foundation Test Series" class="img-fluid rounded">
                        <div class="test-stat-boxes">
                            <div class="test-stat">
                                <h3>100+</h3>
                                <p>Full-length<br>Mock Tests</p>
                            </div>
                            <div class="test-stat">
                                <h3>200+</h3>
                                <p>Chapter-wise<br>Tests</p>
                            </div>
                            <div class="test-stat">
                                <h3>15+</h3>
                                <p>Years Paper<br>Analysis</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Test Series Types -->
    <section class="test-series-types-section bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Our Test Series Programs</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Comprehensive testing solutions for different competitive exams</p>
            
            <div class="test-series-tabs" data-aos="fade-up" data-aos-delay="200">
                <ul class="nav nav-pills justify-content-center mb-4" id="testSeriesTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="jee-tab" data-bs-toggle="pill" data-bs-target="#jee" type="button" role="tab" aria-controls="jee" aria-selected="true">JEE Test Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="neet-tab" data-bs-toggle="pill" data-bs-target="#neet" type="button" role="tab" aria-controls="neet" aria-selected="false">NEET Test Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="foundation-tab" data-bs-toggle="pill" data-bs-target="#foundation" type="button" role="tab" aria-controls="foundation" aria-selected="false">Foundation Test Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="olympiad-tab" data-bs-toggle="pill" data-bs-target="#olympiad" type="button" role="tab" aria-controls="olympiad" aria-selected="false">Olympiad Test Series</button>
                    </li>
                </ul>
                <div class="tab-content" id="testSeriesTabContent">
                    <!-- JEE Test Series -->
                    <div class="tab-pane fade show active" id="jee" role="tabpanel" aria-labelledby="jee-tab">
                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="test-series-card">
                                    <div class="test-series-header">
                                        <h3 class="test-series-title">JEE Main Comprehensive Test Series</h3>
                                        <div class="test-series-badge">Bestseller</div>
                                    </div>
                                    <div class="test-series-content">
                                        <div class="test-series-features">
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 30 Full-length Mock Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 60 Chapter-wise Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 15 Previous Years' Papers with Solutions</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Detailed Performance Analysis</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> All-India Ranking</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Solution Videos for Complex Questions</div>
                                        </div>
                                        <div class="test-series-format">
                                            <span class="format-tag"><i class="fas fa-laptop"></i> Online</span>
                                            <span class="format-tag"><i class="fas fa-file-alt"></i> Offline</span>
                                        </div>
                                        <div class="test-series-price">
                                            <span class="price-tag">₹6,500</span>
                                            <span class="price-original">₹8,000</span>
                                        </div>
                                        <div class="test-series-action">
                                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                                            <a href="#" class="btn btn-outline-secondary ms-2">Download Sample</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="test-series-card">
                                    <div class="test-series-header">
                                        <h3 class="test-series-title">JEE Advanced Master Test Series</h3>
                                        <div class="test-series-badge bg-danger">Top Rated</div>
                                    </div>
                                    <div class="test-series-content">
                                        <div class="test-series-features">
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 20 Full-length Advanced Pattern Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 40 Topic-wise Advanced Level Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 10 Previous Years' Advanced Papers with Solutions</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Expert Analysis and Feedback</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Advanced Problem Solving Strategies</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> One-on-One Doubt Clearing Sessions</div>
                                        </div>
                                        <div class="test-series-format">
                                            <span class="format-tag"><i class="fas fa-laptop"></i> Online</span>
                                            <span class="format-tag"><i class="fas fa-file-alt"></i> Offline</span>
                                        </div>
                                        <div class="test-series-price">
                                            <span class="price-tag">₹8,500</span>
                                            <span class="price-original">₹10,000</span>
                                        </div>
                                        <div class="test-series-action">
                                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                                            <a href="#" class="btn btn-outline-secondary ms-2">Download Sample</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- NEET Test Series -->
                    <div class="tab-pane fade" id="neet" role="tabpanel" aria-labelledby="neet-tab">
                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="test-series-card">
                                    <div class="test-series-header">
                                        <h3 class="test-series-title">NEET Complete Test Series</h3>
                                        <div class="test-series-badge">Most Popular</div>
                                    </div>
                                    <div class="test-series-content">
                                        <div class="test-series-features">
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 30 Full-length NEET Pattern Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 60 Subject-wise Tests (Bio, Chem, Phy)</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> NCERT-based Question Practice</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 10 Previous Years' Papers with Analysis</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> All-India Ranking System</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Detailed Solutions with NCERT References</div>
                                        </div>
                                        <div class="test-series-format">
                                            <span class="format-tag"><i class="fas fa-laptop"></i> Online</span>
                                            <span class="format-tag"><i class="fas fa-file-alt"></i> Offline</span>
                                        </div>
                                        <div class="test-series-price">
                                            <span class="price-tag">₹7,000</span>
                                            <span class="price-original">₹9,000</span>
                                        </div>
                                        <div class="test-series-action">
                                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                                            <a href="#" class="btn btn-outline-secondary ms-2">Download Sample</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="test-series-card">
                                    <div class="test-series-header">
                                        <h3 class="test-series-title">NEET Biology Focus Series</h3>
                                        <div class="test-series-badge bg-success">Specialized</div>
                                    </div>
                                    <div class="test-series-content">
                                        <div class="test-series-features">
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> 40 Biology-focused Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Chapter-wise and Topic-wise Tests</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> NCERT Alignment with References</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Botany and Zoology Separate Focus</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Diagram-based Questions Practice</div>
                                            <div class="ts-feature"><i class="fas fa-check-circle"></i> Biology Expert Mentoring</div>
                                        </div>
                                        <div class="test-series-format">
                                            <span class="format-tag"><i class="fas fa-laptop"></i> Online</span>
                                            <span class="format-tag"><i class="fas fa-file-alt"></i> Offline</span>
                                        </div>
                                        <div class="test-series-price">
                                            <span class="price-tag">₹4,500</span>
                                            <span class="price-original">₹5,500</span>
                                        </div>
                                        <div class="test-series-action">
                                            <a href="contact.php" class="btn btn-primary">Enroll Now</a>
                                            <a href="#" class="btn btn-outline-secondary ms-2">Download Sample</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Test Series Benefits -->
    <section class="test-benefits-section">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Benefits of Our Test Series</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Why our test series is essential for your exam preparation</p>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Identify Weak Areas</h3>
                        <p>Our detailed analysis helps you identify your weak areas, allowing you to focus your preparation on topics that need improvement.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h3>Time Management</h3>
                        <p>Regular practice with timed tests helps you develop better time management skills for the actual examination.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>Exam Psychology</h3>
                        <p>Simulated exam conditions help you build mental strength and overcome exam anxiety and pressure.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3>Progress Tracking</h3>
                        <p>Track your improvement over time with our performance analytics and personalized dashboards.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Competitive Environment</h3>
                        <p>All-India Rankings help you understand your standing among peers and motivate you to improve.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="benefit-box text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>Strategic Learning</h3>
                        <p>Expert solutions help you learn better approaches to solving complex problems and optimizing your approach.</p>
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
                        <li><i class="fas fa-envelope"></i> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="0b62656d644b787e657962786e6d647e656f6a7f626465256e6f7e256265">[email&#160;protected]</a></li>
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