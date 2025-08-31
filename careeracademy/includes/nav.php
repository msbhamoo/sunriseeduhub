<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/sunrise/includes/config.php');
$currentPage = basename($_SERVER['PHP_SELF']);
?>
 <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="logo-text">Sunrise Career</span>
                <span class="academy-text">Academy</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>"  href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'about.php' ? 'active' : ''; ?>"  href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'courses.php' ? 'active' : ''; ?>"  href="courses.php">Courses Offered</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="faculty.php">Our Faculty</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'achievements.php' ? 'active' : ''; ?>"  href="achievements.php">Student Achievements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'study-material.php' ? 'active' : ''; ?>"  href="study-material.php">Study Material</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'test-series.php' ? 'active' : ''; ?>"  href="test-series.php">Test Series</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'blog.php' ? 'active' : ''; ?>"  href="blog.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>"  href="contact.php">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>