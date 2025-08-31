<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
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
                            info@sunriseeduhub.com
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
                <div class="col-md-4">
                    <p class="text-light-50 mb-0">&copy; 2025 Sunrise Edu Group. All rights reserved.</p>
                </div>
                <div class="col-md-4 text-md-center">
                    <?php
                    require_once __DIR__ . '/../admin/includes/visitor_tracker.php';
                    require_once __DIR__ . '/../admin/config.php';
                    
                    $conn = getConnection();
                    
                    // Debug: Check if tables exist
                    $tables_check = [];
                    $required_tables = ['visitor_logs', 'visitor_stats_daily', 'visitor_stats_monthly'];
                    foreach ($required_tables as $table) {
                        $result = $conn->query("SHOW TABLES LIKE '$table'");
                        $tables_check[$table] = $result->num_rows > 0;
                    }
                    
                    if (in_array(false, $tables_check, true)) {
                        echo "<!-- Missing tables: " . implode(', ', array_keys(array_filter($tables_check, function($exists) { return !$exists; }))) . " -->";
                        // Try to create tables
                        $sql = file_get_contents(__DIR__ . '/../admin/db_visitor_tables.sql');
                        $conn->multi_query($sql);
                        while ($conn->more_results()) {
                            $conn->next_result();
                        }
                    }
                    
                    // Track this visit
                    trackVisit($conn);
                    $conn->close();
                    
                    // Get total visitors
                    $totalVisitors = getTotalVisitors();
                    ?>
                    <p class="text-light-50 mb-0">Total Visitors: <?php echo $totalVisitors; ?></p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="#" class="text-light-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-light-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>

        <!-- Mobile Bottom Nav -->
        <div class="mobile-bottom-nav d-md-none">
            <a href="tel:+919876543210">
                <i class="fas fa-phone-alt"></i>
                Call Now
            </a>
            <a href="<?php echo $rootPath; ?>/admissions.php">
                <i class="fas fa-user-plus"></i>
                Apply
            </a>
            <a href="https://maps.app.goo.gl/u1Z7qsau7bpz2ory9" target="_blank">
                <i class="fas fa-location-arrow"></i>
                Direction
            </a>
            <a href="https://wa.me/919876543210" target="_blank">
                <i class="fab fa-whatsapp"></i>
                WhatsApp
            </a>
        </div>
    </footer>

    <!-- Initialize tooltips -->
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script> 