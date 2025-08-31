 <!-- Navigation Bar -->
    <?php include 'includes/header.php'; ?>

    <!-- News Ticker -->
    <!-- <div class="news-ticker py-2 bg-primary">
        <div class="container">
            <div class="d-flex align-items-center">
                <span class="badge bg-warning text-dark me-3">Latest Updates</span>
                <div class="ticker-wrapper">
                    <div class="ticker-content">
                        <span class="me-4">🎓 Admissions Open for 2025-26 Academic Year</span>
                        <span class="me-4">🏆 100% placement record in Engineering</span>
                        <span class="me-4">📢 NEET & JEE Coaching Registrations Starting Soon</span>
                        <span class="me-4">🎉 Our students secured top ranks in Board Exams</span>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Hero Section -->
    <section class="hero-section section-spacing">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Established 2009</span>
                    <h1 class="display-4 fw-bold mb-3 text-primary">Sunrise Edu Group</h1>
                    <p class="lead mb-4 text-dark">
                        "Transforming Rural Society through Value-Based Education" - Premier educational institution in Rajasthan with over 2,500 students and 150+ experienced faculty members.
                    </p>
                    <div class="d-flex gap-3 mb-4 flex-wrap">
                        <a href="<?php echo $rootPath; ?>/admission-form.php" class="btn btn-primary btn-lg hero-btn">
                            <i class="fas fa-user-plus me-2"></i>Apply Now
                        </a>
                        
                        <a href="<?php echo $rootPath; ?>/contact.php" class="btn btn-secondary btn-lg hero-btn">
                            <i class="fas fa-phone-alt me-2"></i>Contact Us
                        </a>
                    </div>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="stat-box text-center fade-in-stat">
                                <div class="fs-3 fw-bold" data-count="2500">0</div>
                                <div class="text-muted">Students</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-box text-center fade-in-stat">
                                <div class="fs-3 fw-bold" data-count="150">0</div>
                                <div class="text-muted">Faculty</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-box text-center fade-in-stat">
                                <div class="fs-3 fw-bold" data-count="15">0</div>
                                <div class="text-muted">Years</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-box text-center fade-in-stat">
                                <div class="fs-3 fw-bold" data-count="98">0</div>
                                <div class="text-muted">% Success</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner rounded-4 shadow">
                            <div class="carousel-item active">
                                <img src="<?php echo $rootPath; ?>/assets/school.png" class="d-block w-100" alt="Students at Sunrise Edu Group">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $rootPath; ?>/assets/p1.webp" class="d-block w-100" alt="Sunrise Campus">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $rootPath; ?>/assets/p2.webp" class="d-block w-100" alt="Sunrise Library">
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
                </div>
            </div>
        </div>
    </section>

    <!-- About Sunrise Edu Group Section -->
    <section class="about-section section-spacing">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-content">
                        <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Since 2009</span>
                        <h2 class="gradient-text-blue mb-4">Nurturing Excellence for Over 15 Years</h2>
                        <p class="lead text-dark mb-4">Sunrise Edu Group has been a beacon of quality education in Sikar, Rajasthan, dedicated to fostering academic brilliance and holistic development. Our institutions provide a supportive and challenging environment where students can achieve their full potential.</p>
                        <p class="mb-4">We believe in a student-centric approach, combining experienced faculty, modern infrastructure, and innovative teaching methodologies to prepare students for future.</p>
                        <div class="d-flex gap-3">
                            <div class="about-stat">
                                <h3 class="gradient-text">15+</h3>
                                <p>Years of Excellence</p>
                            </div>
                            <div class="about-stat">
                                <h3 class="gradient-text">5000+</h3>
                                <p>Students Enrolled</p>
                            </div>
                            <div class="about-stat">
                                <h3 class="gradient-text">95%</h3>
                                <p>Success Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="video-container">
                        <iframe 
                            width="100%" 
                            height="315" 
                            src="https://www.youtube.com/embed/tpiN6rq4PSk" 
                            title="Sunrise Edu Group" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            class="rounded-lg shadow-lg">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    <script>
        // Animate stats numbers
        function animateStatNumber(el, target, duration = 1200) {
            let start = 0;
            const step = Math.ceil(target / (duration / 16));
            const timer = setInterval(() => {
                start += step;
                if (start >= target) {
                    el.textContent = target;
                    clearInterval(timer);
                } else {
                    el.textContent = start;
                }
            }, 16);
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.fade-in-stat .fw-bold[data-count]').forEach((el, i) => {
                setTimeout(() => {
                    animateStatNumber(el, parseInt(el.getAttribute('data-count'), 10));
                }, 600 + i * 200);
            });
        });
    </script>


    <!-- Our Institutions Section -->
    <section class="institutions-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Institutions</h2>
                <p class="section-subtitle">Four specialized institutions under one educational umbrella</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="institution-card">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap text-primary fs-1 mb-3"></i>
                                <h5 class="card-title">Sunrise International Public School</h5>
                                <p class="card-text">CBSE affiliated school offering education from Nursery to Class XII with focus on academic excellence.</p>
                                <a href="<?php echo $rootPath; ?>/school/index.php" class="btn btn-outline-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="institution-card">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-university text-success fs-1 mb-3"></i>
                                <h5 class="card-title">Sunrise College for Higher Studies</h5>
                                <p class="card-text">Undergraduate programs in Arts and Science with experienced faculty and modern curriculum.</p>
                                <a href="college/index.php" class="btn btn-outline-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="institution-card">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-pills text-info fs-1 mb-3"></i>
                                <h5 class="card-title">Sunrise Pharmacy College</h5>
                                <p class="card-text">Professional pharmacy education with D.Pharm and B.Pharm courses approved by PCI.</p>
                                <a href="pharmacy/index.php" class="btn btn-outline-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="institution-card">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-atom text-warning fs-1 mb-3"></i>
                                <h5 class="card-title">Surnise Career Academy</h5>
                                <p class="card-text">Specialized coaching for NEET and JEE with expert faculty and proven teaching methodology.</p>
                                <a href="foundation/index.php" class="btn btn-outline-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <!-- What Makes Us Different Section -->

<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <h2 class="section-title text-start">Scholarships & Aid</h2>
        <p class="mb-4">Merit and need-based support so no talent is left behind.</p>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Up to 100 % tuition waiver for top 1 % scorers.</li>
          <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Need-based grants for rural students.</li>
          <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Sibling & alumni discounts.</li>
        </ul>
        <a href="#" class="btn btn-primary">Check Eligibility</a>
      </div>
      <div class="col-lg-6">
        <div class="p-4 bg-light rounded-3 text-center">
          <h3 class="fw-bold text-orange">₹2.3 Cr</h3>
          <p>Total scholarships awarded last year</p>
          <h3 class="fw-bold text-primary">312</h3>
          <p>Students benefited</p>
        </div>
      </div>
    </div>
  </div>
</section>
    <!-- What Makes Us Different Section -->
    <section class="difference-section py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Makes Us Different</h2>
                <p class="section-subtitle">Our unique approach to education sets us apart</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-brain text-primary fs-1"></i>
                        </div>
                        <h5>Innovative Teaching</h5>
                        <p class="text-muted">Modern pedagogical approaches combined with traditional values for comprehensive learning.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-users text-success fs-1"></i>
                        </div>
                        <h5>Small Class Sizes</h5>
                        <p class="text-muted">Personalized attention with optimal teacher-student ratio for better learning outcomes.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-globe text-info fs-1"></i>
                        </div>
                        <h5>Global Perspective</h5>
                        <p class="text-muted">International curriculum standards with local cultural values and global competencies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Virtual Campus Tour Section -->
<section id="virtualTour" class="virtual-tour-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Experience Sunrise</span>
            <h2 class="section-title">Virtual Campus Tour</h2>
            <p class="section-subtitle">Take an immersive journey through our world-class facilities</p>
        </div>

        <div class="row g-4">
            <!-- Main Campus -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-scale">
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item w-100" style="height: 300px;"
                            src="https://www.youtube.com/embed/Tue9E5dCk-w"
                            title="Main Campus Virtual Tour"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Main Campus Tour</h5>
                        <p class="card-text">Experience our sprawling 25-acre campus, thoughtfully designed to inspire learning and growth at every corner. With state-of-the-art facilities including smart classrooms, modern labs, a well-stocked library, expansive sports grounds, and serene green spaces, the campus offers a perfect blend of academic excellence and holistic development. Whether in the classroom or on the field, students thrive in an environment that supports innovation, creativity, and well-being.</p>
                    </div>
                </div>
            </div>

            <!-- 360° Tours -->
            <div class="col-lg-6">
                <div class="row g-4">
                    <!-- Academic Block -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-scale">
                            <img src="<?php echo $rootPath; ?>/assets/img1.jpeg" class="card-img-top" alt="Academic Block" 
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-title">Academic Block</h6>
                                <a href="#" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#tourModal">
                                    <i class="fas fa-vr-cardboard me-2"></i>View in 360°
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Labs -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-scale">
                            <img src="<?php echo $rootPath; ?>/assets/img2.jpeg" class="card-img-top" alt="Laboratories" 
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-title">Modern Labs</h6>
                                <a href="#" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#tourModal">
                                    <i class="fas fa-vr-cardboard me-2"></i>View in 360°
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Library -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-scale">
                            <img src="<?php echo $rootPath; ?>/assets/img5.jpg" class="card-img-top" alt="Library" 
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-title">Central Library</h6>
                                <a href="#" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#tourModal">
                                    <i class="fas fa-vr-cardboard me-2"></i>View in 360°
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sports -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-scale">
                            <img src="<?php echo $rootPath; ?>/assets/img4.jpeg" class="card-img-top" alt="Sports Facilities" 
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-title">Sports Complex</h6>
                                <a href="#" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#tourModal">
                                    <i class="fas fa-vr-cardboard me-2"></i>View in 360°
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Virtual Tour Request Form -->
        <div class="row mt-5">
            <div class="col-lg-6 mx-auto text-center">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="mb-4">Schedule a Personalized Virtual Tour</h5>
                    <form id="virtualTourForm">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="mb-3">
                            <select class="form-select" required>
                                <option value="">Select Institution</option>
                                <option value="school">Sunrise School</option>
                                <option value="college">College of Higher Studies</option>
                                <option value="pharmacy">Pharmacy College</option>
                                <option value="foundation">Career Academy</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Schedule Tour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Blog Posts Section -->
<section class="blog-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Latest Updates & News</h2>
            <p class="section-subtitle">Stay informed about our latest achievements and announcements</p>
        </div>
        
        <div class="row">
            <?php
            include_once('admin/config.php');
            include_once('admin/db_utils.php');

            try {
                $conn = getConnection();
                
                // Debug connection
                echo '<!-- Database connected successfully -->';
                
                // Get latest 3 visible blogs from all institutions
                $query = "
                    SELECT blogs.*, 
                           CASE 
                               WHEN institution = 'school' THEN 'Sunrise School'
                               WHEN institution = 'college' THEN 'Sunrise College'
                               WHEN institution = 'pharmacy' THEN 'Pharmacy College'
                               WHEN institution = 'foundation' THEN 'Career Academy'
                               WHEN institution = 'main' THEN 'Sunrise Group'
                               ELSE institution
                           END as institution_name
                    FROM blogs 
                    WHERE is_visible = 1
                    ORDER BY created_at DESC 
                    LIMIT 3
                ";
                $stmt = $conn->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();
                $blogs = array();
                while ($row = $result->fetch_assoc()) {
                    $blogs[] = $row;
                }
                
                // Debug: Print number of blogs found
                echo '<!-- Found ' . count($blogs) . ' blogs -->';
                
                // Debug: Print blog data
                foreach ($blogs as $blog) {
                    echo '<!-- Blog: ' . htmlspecialchars(json_encode($blog)) . ' -->';
                    // Create excerpt by stripping HTML tags first, then truncating
                    $stripped_content = strip_tags($blog['description']);
                    $excerpt = strlen($stripped_content) > 150 ? substr($stripped_content, 0, 150) . '...' : $stripped_content;
                    $date = date('M d, Y', strtotime($blog['created_at']));
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 blog-card shadow-sm">
                            <?php if (!empty($blog['image_path'])): ?>
                            <img src="<?php echo $rootPath; ?>/admin/uploads/<?php echo htmlspecialchars($blog['image_path']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($blog['title']); ?>"
                                 style="height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt me-1"></i> <?php echo $date; ?>
                                    </small>
                                    <?php if (!empty($blog['institution'])): ?>
                                    <span class="badge <?php
                                        switch($blog['institution']) {
                                            case 'school':
                                                echo 'bg-primary';
                                                break;
                                            case 'college':
                                                echo 'bg-success';
                                                break;
                                            case 'pharmacy':
                                                echo 'bg-info';
                                                break;
                                            case 'foundation':
                                                echo 'bg-warning text-dark';
                                                break;
                                            default:
                                                echo 'bg-secondary';
                                        }
                                    ?> ms-2">
                                        <i class="<?php
                                            switch($blog['institution']) {
                                                case 'school':
                                                    echo 'fas fa-graduation-cap';
                                                    break;
                                                case 'college':
                                                    echo 'fas fa-university';
                                                    break;
                                                case 'pharmacy':
                                                    echo 'fas fa-pills';
                                                    break;
                                                case 'foundation':
                                                    echo 'fas fa-atom';
                                                    break;
                                                default:
                                                    echo 'fas fa-building';
                                            }
                                        ?> me-1"></i>
                                        <?php echo htmlspecialchars($blog['institution_name']); ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
                                <p class="card-text"><?php echo strip_tags($excerpt); ?></p>
                            </div>
                            <div class="card-footer bg-transparent border-top-0">
                                <a href="<?php echo $rootPath; ?>/blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    Read More <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                
                $conn = null;
            } catch (PDOException $e) {
                error_log("Error fetching blogs: " . $e->getMessage());
                echo '<div class="col-12 text-center">Unable to load blog posts at the moment. Error: ' . $e->getMessage() . '</div>';
            }
            
            // Debug information
            if (empty($blogs)) {
                echo '<div class="col-12 text-center">No blog posts found.</div>';
            }
            ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo $rootPath; ?>/blogs.php" class="btn btn-primary">
                View All Posts <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>


 <!-- Our Achievers Section -->
    <section class="achievers-section section-spacing bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Success Stories</span>
                <h2 class="gradient-text-blue">Our Star Achievers</h2>
                <p class="lead text-muted">Meet some of our outstanding students who have made us proud</p>
            </div>
            
            <div class="achievers-slider">
                <div class="row">
                    <!-- CBSE Achiever -->
                    <div class="col-md-4 mb-4">
                        <div class="achiever-card">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="badge bg-primary-soft text-primary mb-3">CBSE Board</div>
                                    <h5 class="card-title">Rahul Sharma</h5>
                                    <p class="text-muted mb-3">Class XII - 98.8%</p>
                                    <p class="card-text">Secured AIR 156 in JEE Advanced 2024</p>
                                    <div class="achievement-badges mt-3">
                                        <span class="badge bg-success">IIT Delhi</span>
                                        <span class="badge bg-info">Computer Science</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Medical Achiever -->
                    <div class="col-md-4 mb-4">
                        <div class="achiever-card">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="badge bg-primary-soft text-primary mb-3">NEET Achiever</div>
                                    <h5 class="card-title">Priya Patel</h5>
                                    <p class="text-muted mb-3">NEET Score: 695/720</p>
                                    <p class="card-text">Selected for MBBS at AIIMS Delhi</p>
                                    <div class="achievement-badges mt-3">
                                        <span class="badge bg-success">AIIMS</span>
                                        <span class="badge bg-info">State Rank 3</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pharmacy Achiever -->
                    <div class="col-md-4 mb-4">
                        <div class="achiever-card">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="badge bg-primary-soft text-primary mb-3">B.Pharm</div>
                                    <h5 class="card-title">Amit Kumar</h5>
                                    <p class="text-muted mb-3">University Gold Medalist</p>
                                    <p class="card-text">Placed at Apollo Pharmaceuticals</p>
                                    <div class="achievement-badges mt-3">
                                        <span class="badge bg-success">Research Scholar</span>
                                        <span class="badge bg-info">9.8 CGPA</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- What Our Students Say Section -->
    <section class="testimonials-section py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Students Say</h2>
                <p class="section-subtitle">Success stories from our alumni and current students</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="stars mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"Sunrise Edu Group gave me the perfect foundation for my medical career. The NEET coaching was exceptional!"</p>
                                <div class="d-flex align-items-center mt-3">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&q=80" alt="Student" class="rounded-circle me-3" width="50" height="50">
                                    <div>
                                        <h6 class="mb-0">Rahul Sharma</h6>
                                        <small class="text-muted">MBBS Student, AIIMS</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="stars mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"The teachers here don't just teach subjects, they shape personalities. Forever grateful to my alma mater."</p>
                                <div class="d-flex align-items-center mt-3">
                                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&q=80" alt="Student" class="rounded-circle me-3" width="50" height="50">
                                    <div>
                                        <h6 class="mb-0">Priya Agarwal</h6>
                                        <small class="text-muted">Software Engineer, TCS</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="stars mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"Best pharmacy college in Rajasthan! Excellent faculty and practical training prepared me for my career."</p>
                                <div class="d-flex align-items-center mt-3">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&q=80" alt="Student" class="rounded-circle me-3" width="50" height="50">
                                    <div>
                                        <h6 class="mb-0">Amit Kumar</h6>
                                        <small class="text-muted">Pharmacist, Apollo Hospital</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ready to Start Your Educational Journey CTA -->
      <!-- <section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="section-title">Get Our 2025 Prospectus</h2>
    <p class="mb-4">Everything you need to know—courses, fees, faculty, facilities—in one PDF.</p>
    <a href="<?php echo $rootPath; ?>/assets/prospectus.pdf" class="btn btn-lg btn-primary">
      <i class="fas fa-download me-2"></i>Download Prospectus
    </a>
  </div>
</section> -->



<!-- Tour Modal for 360° Views -->
<div class="modal fade" id="tourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">360° Virtual Tour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe src="about:blank" id="tour360Frame" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-scale {
        transition: transform 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.02);
    }
    .virtual-tour-section .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .virtual-tour-section .embed-responsive {
        border-radius: 12px 12px 0 0;
    }
    #virtualTourForm .form-control,
    #virtualTourForm .form-select {
        padding: 0.75rem;
        border-radius: 8px;
    }
</style>



    <!-- Social Media Feed Section -->
    <section class="social-feed-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Connect With Us</h2>
                <p class="section-subtitle">Stay updated with our latest activities and announcements</p>
            </div>
            
            <div class="row g-6">
                <!-- Facebook Feed -->
                <div class="col-lg-4 mb-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white py-3">
                            <i class="fab fa-facebook me-2"></i>Facebook Updates
                        </div>
                        <div class="card-body p-0">
                            <div class="fb-page" 
                                data-href="https://www.facebook.com/sunriseeduhubnechhwa" 
                                data-tabs="timeline" 
                                data-width="500" 
                                data-height="600" 
                                data-small-header="true" 
                                data-adapt-container-width="true" 
                                data-hide-cover="false" 
                                data-show-facepile="true">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Instagram Feed -->
                <div class="col-lg-4 mb-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-gradient text-white py-3" style="background: #E1306C;">
                            <i class="fab fa-instagram me-2"></i>Instagram Feed
                        </div>
                        <div class="card-body p-0">
                            <div class="instagram-feed">
                                <blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/sunriseeduhubnechhwa/"
                                    data-instgrm-version="14" style="max-width:500px; min-width:326px; width:99.375%;"></blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Scripts -->
    <!-- Facebook SDK -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" 
        src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v17.0" 
        nonce="random_nonce">
    </script>

    <!-- Instagram Embed Script -->
    <script async src="//www.instagram.com/embed.js"></script>

    <!-- Floating Quick Links -->
    <div class="quick-links-floating">
        <div class="quick-links-toggle">
            <button class="btn btn-primary rounded-circle shadow-lg pulse-animation" id="quickLinksToggle" title="Quick Access">
                <i class="fas fa-bolt"></i>
            </button>
        </div>
        <div class="quick-links-menu shadow-lg">
            <div class="list-group">
                <div class="list-group-item text-center bg-primary text-white">
                    <strong>Quick Access</strong>
                </div>
                <a href="contact.php" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-phone-alt me-3"></i>
                    <div>
                        <div class="fw-bold">Quick Enquiry</div>
                        <small class="text-muted">Get instant response</small>
                    </div>
                </a>
                <a href="#" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-money-bill me-3"></i>
                    <div>
                        <div class="fw-bold">Fee Structure</div>
                        <small class="text-muted">Course-wise fees</small>
                    </div>
                </a>
                <a href="calendar.php" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-calendar-alt me-3"></i>
                    <div>
                        <div class="fw-bold">Academic Calendar</div>
                        <small class="text-muted">Important dates</small>
                    </div>
                </a>
                <a href="#virtualTour" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-video me-3"></i>
                    <div>
                        <div class="fw-bold">Virtual Tour</div>
                        <small class="text-muted">Explore campus</small>
                    </div>
                </a>
                <a href="transport.php" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-bus me-3"></i>
                    <div>
                        <div class="fw-bold">Transport Routes</div>
                        <small class="text-muted">Bus schedules</small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <style>
        /* Quick Links Floating Styles */
        .quick-links-floating {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .quick-links-toggle button {
            width: 60px;
            height: 60px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            background: #1A237E;
            border: none;
        }

        .quick-links-toggle button:hover {
            transform: scale(1.1);
            background: #283593;
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(26, 35, 126, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(26, 35, 126, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(26, 35, 126, 0);
            }
        }

        .quick-links-menu {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            border-radius: 12px;
            overflow: hidden;
            width: 280px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .quick-links-menu.active {
            opacity: 1;
            visibility: visible;
            right: 80px;
        }

        .quick-links-menu .list-group-item {
            border: none;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding: 15px 20px;
            transition: all 0.3s ease;
        }

        .quick-links-menu .list-group-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .quick-links-menu .list-group-item i {
            font-size: 1.2rem;
            color: #1A237E;
        }

        @media (max-width: 768px) {
            .quick-links-floating {
                right: 10px;
            }
            .quick-links-menu {
                width: 260px;
            }
            .quick-links-toggle button {
                width: 50px;
                height: 50px;
            }
        }
    </style>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Virtual Tour Modal Handler
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
            button.addEventListener('click', function() {
                const locationId = this.closest('.card').querySelector('.card-title').textContent;
                const tourFrame = document.getElementById('tour360Frame');
                // Replace with actual 360° tour URLs based on location
                const tourUrls = {
                    'Academic Block': 'https://example.com/360-tour/academic-block',
                    'Modern Labs': 'https://example.com/360-tour/labs',
                    'Central Library': 'https://example.com/360-tour/library',
                    'Sports Complex': 'https://example.com/360-tour/sports'
                };
                tourFrame.src = tourUrls[locationId] || 'about:blank';
            });
        });

        // Virtual Tour Form Handler
        document.getElementById('virtualTourForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Thank you! We will contact you soon to schedule your personalized virtual tour.');
            this.reset();
        });

        // Quick Links Toggle
        document.getElementById('quickLinksToggle').addEventListener('click', function() {
            document.querySelector('.quick-links-menu').classList.toggle('active');
        });

        // Close Quick Links when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.quick-links-floating')) {
                document.querySelector('.quick-links-menu').classList.remove('active');
            }
        });

        // Professional navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Animated Number Counter for Statistics
        function animateCounter(element, target, duration = 2000) {
            const start = 0;
            const increment = target / (duration / 16);
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 16);
        }

        // Counter Animation Observer
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    const target = parseInt(entry.target.getAttribute('data-count'));
                    animateCounter(entry.target, target);
                }
            });
        }, { threshold: 0.5 });

        // Observe all stat numbers
        document.querySelectorAll('.stat-number[data-count]').forEach(el => {
            counterObserver.observe(el);
        });

        // Clean, professional scroll animations
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        };

        const animationObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);

   

        // Add dynamic CSS for floating petals
       
        // Parallax effect for hero section
        function addParallaxEffect() {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallaxElements = document.querySelectorAll('.mandala, .hero-bg-pattern');
                
                parallaxElements.forEach(element => {
                    const speed = element.dataset.speed || 0.5;
                    element.style.transform = `translateY(${scrolled * speed}px)`;
                });
            });
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Observe elements for staggered animations
            document.querySelectorAll('.hero-content, .animated-stat, .indian-card, .feature-card, .testimonial-card').forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(40px) scale(0.95)';
                el.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                animationObserver.observe(el);
            });

            // Initialize enhanced features
            addCulturalAnimations();
            addFestivalGreeting();
            enhanceButtonEffects();
            addParallaxEffect();
            
            // Add festival pulse animation to CSS
            const festivalStyle = document.createElement('style');
            festivalStyle.textContent = `
                @keyframes festivalPulse {
                    0%, 100% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                }
            `;
            document.head.appendChild(festivalStyle);
        });

        // Smooth scrolling for navigation links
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
    </script>
</body>
</html>