<?php
require_once __DIR__ . '/bootstrap.php';

// Get marquee updates
$marquee_updates = getActiveMarqueeUpdates();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunrise College of Pharmacy - Best Pharmacy College in Sikar, Rajasthan</title>
    <meta name="description" content="Sunrise College of Pharmacy, established in 2021, offers PCI-approved D.Pharm and B.Pharm programs in Nechhwa, Sikar, Rajasthan. Apply now for pharmacy education excellence.">
    <meta name="keywords" content="Best Pharmacy College in Sikar, PCI approved pharmacy college Rajasthan, D.Pharm College in Nechhwa, B.Pharm admission 2025 Rajasthan, Sunrise College of Pharmacy admissions">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Font-awesome for new icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AOS (Animate-On-Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Tiny slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tiny-slider@2.9.4/dist/tiny-slider.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- 🔥 Top Announcement Bar -->
    <div class="announcement-bar">
        <div class="container-fluid px-0">
            <div class="marquee">
                <span>
                    🎓 Admissions 2025 open for D.Pharm & B.Pharm | 📞 Call +91 98765 43210 |
                    🗓️ Last date to apply: 31 Aug 2025 | 💉 Free Health-Camp on 15 Aug
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <div class="d-flex align-items-center">
                    <i class="bi bi-capsule-pill text-secondary me-2 fs-3"></i>
                    <div>
                        <span class="fw-bold text-primary">Sunrise College</span>
                        <small class="d-block text-secondary">of Pharmacy</small>
                    </div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about-college">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admissions.php">Admissions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="facilities.php">Facilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="faculty.php">Faculty</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#placements">Placements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
