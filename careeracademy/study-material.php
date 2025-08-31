<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Access quality study material for IIT-JEE, NEET and other competitive exams at Surnise Career Academy - Comprehensive books, practice papers and digital resources">
    <meta name="keywords" content="IIT-JEE study material, NEET preparation books, Competitive exam practice papers, Surnise Career Academy resources, Best study material for JEE">
    <title>Study Material - Surnise Career Academy</title>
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
            <h1 data-aos="fade-up">Study Material</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Study Material</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Study Material Intro -->
    <section class="study-material-intro">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title">Comprehensive Learning Resources</h2>
                    <div class="section-separator"></div>
                    <p class="mb-4">At Surnise Career Academy, we believe that quality study material forms the backbone of effective exam preparation. Our team of experienced educators has developed comprehensive study materials that are meticulously designed to cover all aspects of competitive exam preparation.</p>
                    <p class="mb-4">Our study materials are regularly updated to align with the latest examination patterns and syllabus changes. They are structured to provide conceptual clarity, ample practice, and strategic exam preparation guidance.</p>
                    <div class="study-material-features">
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Concept-focused Content</h4>
                                <p>Clear explanations with illustrative examples for better understanding</p>
                            </div>
                        </div>
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Extensive Practice Questions</h4>
                                <p>Graded exercises to build confidence from basic to advanced level</p>
                            </div>
                        </div>
                        <div class="feature-row">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Previous Years' Questions</h4>
                                <p>Thorough analysis of examination patterns and important topics</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="study-material-image">
                        <img src="./images/study-material-hero.jpg" alt="Sunrise Foundation Study Material" class="img-fluid rounded">
                        <div class="material-stat-boxes">
                            <div class="material-stat">
                                <h3>2500+</h3>
                                <p>Practice Questions<br>Per Subject</p>
                            </div>
                            <div class="material-stat">
                                <h3>15+</h3>
                                <p>Book Series<br>Available</p>
                            </div>
                            <div class="material-stat">
                                <h3>24/7</h3>
                                <p>Digital Access<br>Available</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Series -->
    <section class="book-series-section bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Our Book Series</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Comprehensive resources designed for different competitive exams</p>
            
            <div class="study-material-tabs" data-aos="fade-up" data-aos-delay="200">
                <ul class="nav nav-pills justify-content-center mb-4" id="materialTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="jee-tab" data-bs-toggle="pill" data-bs-target="#jee" type="button" role="tab" aria-controls="jee" aria-selected="true">JEE Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="neet-tab" data-bs-toggle="pill" data-bs-target="#neet" type="button" role="tab" aria-controls="neet" aria-selected="false">NEET Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="foundation-tab" data-bs-toggle="pill" data-bs-target="#foundation" type="button" role="tab" aria-controls="foundation" aria-selected="false">Foundation Series</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="olympiad-tab" data-bs-toggle="pill" data-bs-target="#olympiad" type="button" role="tab" aria-controls="olympiad" aria-selected="false">Olympiad Series</button>
                    </li>
                </ul>
                <div class="tab-content" id="materialTabContent">
                    <!-- JEE Series -->
                    <div class="tab-pane fade show active" id="jee" role="tabpanel" aria-labelledby="jee-tab">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="/images/Physics.jpg" alt="Physics for JEE" class="img-fluid">
                                        <div class="book-tag">Bestseller</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">Complete Physics for JEE</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 2 Volumes</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 1200+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 1500+ Problems</div>
                                        </div>
                                        <p>A comprehensive guide covering all physics topics for JEE Main & Advanced with detailed theory, solved examples, and practice problems of varying difficulty levels.</p>
                                        <div class="book-features">
                                            <span>Chapter Tests</span>
                                            <span>Solved MCQs</span>
                                            <span>Shortcuts</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="./images/book-chemistry-jee.jpg" alt="Chemistry for JEE" class="img-fluid">
                                        <div class="book-tag">New Edition</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">Mastering Chemistry for JEE</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 3 Volumes</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 1400+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 1800+ Problems</div>
                                        </div>
                                        <p>Covers Physical, Organic, and Inorganic Chemistry in depth with special focus on reaction mechanisms, named reactions, and important concepts for JEE.</p>
                                        <div class="book-features">
                                            <span>NCERT Mapping</span>
                                            <span>Previous Questions</span>
                                            <span>Memory Maps</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="./images/book-maths-jee.jpg" alt="Mathematics for JEE" class="img-fluid">
                                        <div class="book-tag">Top Rated</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">Advanced Mathematics for JEE</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 2 Volumes</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 1300+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 2000+ Problems</div>
                                        </div>
                                        <p>Comprehensive coverage of Algebra, Calculus, Trigonometry, Coordinate Geometry with shortcuts, tricks, and step-by-step solutions for complex problems.</p>
                                        <div class="book-features">
                                            <span>Shortcut Methods</span>
                                            <span>Past JEE Problems</span>
                                            <span>Formula Sheets</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- NEET Series -->
                    <div class="tab-pane fade" id="neet" role="tabpanel" aria-labelledby="neet-tab">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="./images/book-biology-neet.jpg" alt="Biology for NEET" class="img-fluid">
                                        <div class="book-tag">Most Popular</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">Complete Biology for NEET</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 2 Volumes</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 1500+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 2500+ MCQs</div>
                                        </div>
                                        <p>Comprehensive coverage of Botany and Zoology with NCERT-based concepts, diagrams, flowcharts, and application-based questions for NEET preparation.</p>
                                        <div class="book-features">
                                            <span>NCERT Aligned</span>
                                            <span>Detailed Diagrams</span>
                                            <span>Topic-wise MCQs</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="./images/book-physics-neet.jpg" alt="Physics for NEET" class="img-fluid">
                                        <div class="book-tag">Updated</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">Essential Physics for NEET</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 1 Volume</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 800+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 1200+ MCQs</div>
                                        </div>
                                        <p>NEET-focused physics book covering all important concepts with emphasis on NCERT alignment and previous years' question patterns.</p>
                                        <div class="book-features">
                                            <span>NCERT Focused</span>
                                            <span>Concept Summaries</span>
                                            <span>Revision Notes</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="./images/book-chemistry-neet.jpg" alt="Chemistry for NEET" class="img-fluid">
                                        <div class="book-tag">Recommended</div>
                                    </div>
                                    <div class="book-content">
                                        <h3 class="book-title">NEET Chemistry Guide</h3>
                                        <div class="book-details">
                                            <div class="book-detail"><i class="fas fa-book"></i> 2 Volumes</div>
                                            <div class="book-detail"><i class="fas fa-file-alt"></i> 900+ Pages</div>
                                            <div class="book-detail"><i class="fas fa-tasks"></i> 1500+ MCQs</div>
                                        </div>
                                        <p>Comprehensive chemistry resource with special focus on NCERT content, important reactions, and NEET-pattern questions with detailed solutions.</p>
                                        <div class="book-features">
                                            <span>NCERT Based</span>
                                            <span>Previous Questions</span>
                                            <span>Quick Revision</span>
                                        </div>
                                        <a href="contact.php" class="btn btn-outline-primary mt-3">Request Sample</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Digital Resources -->
    <section class="digital-resources-section">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Digital Learning Resources</h2>
            <div class="section-separator"></div>
            <p class="section-subtitle text-center mb-5" data-aos="fade-up" data-aos-delay="100">Access our comprehensive digital learning materials anytime, anywhere</p>
            
            <div class="row">
                <div class="col-lg-6 mb-5" data-aos="fade-right">
                    <div class="digital-resource-image">
                        <img src="./images/digital-resources.jpg" alt="Digital Learning Resources" class="img-fluid rounded">
                        <div class="digital-stat-overlay">
                            <div class="digital-stat">
                                <h3>5000+</h3>
                                <p>Video Lessons</p>
                            </div>
                            <div class="digital-stat">
                                <h3>10000+</h3>
                                <p>Practice Questions</p>
                            </div>
                            <div class="digital-stat">
                                <h3>200+</h3>
                                <p>Mock Tests</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="digital-resources-list">
                        <div class="digital-resource-item">
                            <div class="resource-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="resource-content">
                                <h3>Video Lectures</h3>
                                <p>Access comprehensive video lectures by our expert faculty covering all subjects and topics for JEE, NEET, and Foundation courses. Each concept is explained with animations, examples, and problem-solving approaches.</p>
                            </div>
                        </div>
                        <div class="digital-resource-item">
                            <div class="resource-icon">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <div class="resource-content">
                                <h3>Interactive Learning Platform</h3>
                                <p>Our adaptive learning platform identifies your strengths and weaknesses, providing personalized learning paths and practice questions to improve your performance in specific areas.</p>
                            </div>
                        </div>
                        <div class="digital-resource-item">
                            <div class="resource-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="resource-content">
                                <h3>eBooks & PDF Resources</h3>
                                <p>Download and access our entire collection of books, notes, and study materials in digital format for convenient learning on any device, anytime, anywhere.</p>
                            </div>
                        </div>
                        <div class="digital-resource-item">
                            <div class="resource-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="resource-content">
                                <h3>Performance Analytics</h3>
                                <p>Track your progress with detailed analytics on test performance, topic-wise strengths and weaknesses, time management, and personalized improvement strategies.</p>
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
                        <li><i class="fas fa-envelope"></i> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="d5bcbbb3ba95a6a0bba7bca6b0b3baa0bbb1b4a1bcbabbfbb0b1a0fbbcbb">[email&#160;protected]</a></li>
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