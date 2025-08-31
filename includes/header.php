<?php 
require_once 'config.php';
require_once __DIR__ . '/../admin/db_utils.php';

// Get marquee updates
$marquee_updates = getActiveMarqueeUpdates();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    
    <!-- Common Meta Tags -->
    
    <style>
        /* Navbar Styling */
        .navbar {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1030;
        }
        
        /* Add padding to body to prevent content from going under navbar and update bar */
        body {
            padding-top: 120px; /* Combined padding for navbar (76px) and update bar (44px) */
        }
        
        .navbar-brand img.navbar-logo {
            height: 50px;
            width: auto;
        }

        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .mobile-bottom-nav a {
            color: #333;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.8rem;
            padding: 5px 0;
        }

        .mobile-bottom-nav a i {
            font-size: 1.2rem;
            margin-bottom: 3px;
            color: #0d6efd;
        }

        .mobile-bottom-nav a:hover {
            color: #0d6efd;
        }
@media (max-width: 991.98px) {
    .navbar-nav .nav-link {
        font-size: 0.9rem; /* Slightly smaller */
        padding: 0.5rem 0.75rem; /* Adjust padding */
    }
}
        /* Mobile Responsive Adjustments */
        @media (max-width: 767.98px) {
            body {
                padding-top: 100px; /* Reduced padding for mobile */
            }
            .navbar {
                padding: 5px 0;
            }
            .navbar-brand img.navbar-logo {
                height: 35px; /* Slightly smaller logo on mobile */
            }
            .update-bar {
                top: 56px; /* Position below the navbar */
                padding: 0.2rem 0;
                font-size: 0.85rem;
            }
            footer {
                padding-bottom: 80px !important; /* Space for mobile bottom nav */
            }
            .mobile-bottom-nav {
                height: 65px; /* Fixed height for mobile nav */
            }
        }
    </style>
    <meta name="keywords" content="best CBSE school in Sikar, top JEE coaching Sikar, NEET coaching Rajasthan, Sunrise Edu Group, Sikar school admission 2025">
    <link rel="canonical" href="https://sunriseeduhub.com/<?php echo $current_page; ?>" />
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo $page_title; ?>" />
    <meta property="og:description" content="<?php echo $page_description; ?>" />
    <meta property="og:image" content="https://sunriseeduhub.com/assets/seo-hero-school.jpg" />
    <meta property="og:url" content="https://sunriseeduhub.com/<?php echo $current_page; ?>" />
    <meta property="og:type" content="website" />
    
    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo $page_title; ?>" />
    <meta name="twitter:description" content="<?php echo $page_description; ?>" />
    <meta name="twitter:image" content="https://sunriseeduhub.com/assets/seo-hero-school.jpg" />
    
    <!-- Common CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Merriweather:wght@300;400;700&family=Kalam:wght@400;700&display=swap" rel="stylesheet">
    <link href="<?php echo $rootPath; ?>/assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <!-- Professional Update Bar -->
    <div class="update-bar">
        <div class="marquee-content">
            <?php if (!empty($marquee_updates)): ?>
                <?php foreach ($marquee_updates as $index => $update): ?>
                    <span class="me-4">
                        <span class="institution-tag"><?php echo strtoupper($update['institution']); ?></span>
                        <span class="marquee-title"><b><?php echo htmlspecialchars($update['title']); ?></b></span>
                        <span class="marquee-separator">:</span>
                        <span class="marquee-description"><?php echo htmlspecialchars($update['description']); ?></span>
                    </span>
                    <?php if ($index < count($marquee_updates) - 1): ?>
                        <span class="marquee-separator">|</span>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="me-4">
                    <span class="institution-tag">MAIN</span>
                    <span class="marquee-title">Admissions Open</span>
                    <span class="marquee-separator">:</span>
                    <span class="marquee-description">2025-26 Session Started</span>
                </span>
                <span class="marquee-separator">|</span>
                <span class="me-4">
                    <span class="institution-tag">JEE</span>
                    <span class="marquee-title">Results</span>
                    <span class="marquee-separator">:</span>
                    <span class="marquee-description">85% Success in JEE Mains</span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-md navbar-light fixed-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="index.php">
                <img src="<?php echo $rootPath; ?>/assets/group_logoo.png" alt="Sunrise Edu Group" class="navbar-logo">
                <!-- <span class="brand-text">Sunrise <span class="text-primary">Edu Group</span></span> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>" href="about.php">
                            <i class="fas fa-info-circle me-1"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'institutions.php' ? 'active' : ''; ?>" href="institutions.php">
                            <i class="fas fa-university me-1"></i> Our Institutions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'achievements.php' ? 'active' : ''; ?>" href="achievements.php">
                            <i class="fas fa-trophy me-1"></i> Achievements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'admissions.php' ? 'active' : ''; ?>" href="admissions.php">
                            <i class="fas fa-user-graduate me-1"></i> Admissions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'resources.php' ? 'active' : ''; ?>" href="resources.php">
                            <i class="fas fa-book me-1"></i> Resources
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>" href="contact.php">
                            <i class="fas fa-envelope me-1"></i> Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
