<?php
// Start the session at the very beginning
session_start();

// Include necessary files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_utils.php';

// Ensure uploads directory exists
$uploadsDir = __DIR__ . '/uploads';
if (!file_exists($uploadsDir)) {
    mkdir($uploadsDir, 0777, true);
}

// Default page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$institution = isset($_GET['institution']) ? $_GET['institution'] : 'all';
$contentFile = 'dashboard.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password']; // Don't sanitize passwords
    
    if (login($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid username or password";
        $page = 'login';
    }
}

// Handle logout
if ($page === 'logout') {
    logout();
    header('Location: index.php');
    exit;
}

// Check authentication
if ($page !== 'login' && !isLoggedIn()) {
    $page = 'login';
    $contentFile = 'login.php';
}

// Handle module actions
if (isLoggedIn()) {
    // Determine content file based on page
    switch ($page) {
        case 'login':
            $contentFile = 'login.php';
            break;
        case 'blogs':
            $contentFile = 'modules/blogs.php';
            break;
        case 'news':
            $contentFile = 'modules/news.php';
            break;
        case 'marquee':
            $contentFile = 'modules/marquee.php';
            break;
        case 'achievements':
            $contentFile = 'modules/achievements.php';
            break;
        case 'testimonials':
            $contentFile = 'modules/testimonials.php';
            break;
        case 'carousel':
            $contentFile = 'modules/carousel.php';
            break;
        case 'seo':
            $contentFile = 'modules/seo.php';
            break;
        case 'statistics':
            $contentFile = 'modules/statistics.php';
            break;
        default:
            $contentFile = 'dashboard.php';
    }
}

// Helper functions for dashboard
function getTotalBlogs() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM blogs");
    if (!$result) {
        return 0;
    }
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['count'] ?? 0;
}

function getTotalNews() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM news");
    if (!$result) {
        return 0;
    }
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['count'] ?? 0;
}

function getTotalUsers() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if (!$result) {
        return 0;
    }
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['count'] ?? 0;
}

// Include visitor tracking functionality
require_once __DIR__ . '/includes/visitor_tracker.php';

// Get DB connection for modules
function getDbConnection() {
    return getConnection();
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunrise Edu Hub Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Material Design Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <style>
        :root {
            --bs-primary: #1976D2;
            --bs-secondary: #6c757d;
        }
        
        body.dark-mode {
            --bs-body-bg: #121212;
            --bs-body-color: #e0e0e0;
            --bs-card-bg: #1e1e1e;
            --bs-card-border-color: #333;
            --bs-table-bg: #1e1e1e;
            --bs-table-striped-bg: #2a2a2a;
            --bs-table-hover-bg: #303030;
            --bs-border-color: #333;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }
        
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .sidebar .nav-link {
            font-weight: 500;
            color: #333;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link.active {
            color: #1976D2;
        }
        
        .sidebar .material-icons {
            margin-right: 10px;
        }
        
        .sidebar-heading {
            font-size: .75rem;
            text-transform: uppercase;
        }
        
        main {
            padding-top: 56px;
        }
        
        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
        }
        
        .preview-image {
            max-width: 100px;
            max-height: 60px;
            border-radius: 4px;
            object-fit: cover;
        }
        
        #dark-mode-toggle {
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            color: inherit;
            transition: transform 0.2s ease;
        }
        
        #dark-mode-toggle:hover {
            transform: rotate(45deg);
        }

        /* Dashboard specific styles */
        .card-counter {
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 20px 10px;
            background-color: #fff;
            height: 100px;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        .card-counter:hover {
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-counter i {
            font-size: 4em;
            opacity: 0.3;
        }

        .card-counter .count-numbers {
            position: absolute;
            right: 35px;
            top: 20px;
            font-size: 32px;
            font-weight: 700;
        }

        .card-counter .count-name {
            position: absolute;
            right: 35px;
            top: 65px;
            font-style: italic;
            opacity: 0.7;
        }

        .card-counter.primary {
            background-color: #1976D2;
            color: #FFF;
        }

        .card-counter.success {
            background-color: #4CAF50;
            color: #FFF;
        }

        .card-counter.info {
            background-color: #00BCD4;
            color: #FFF;
        }

        .card-counter.warning {
            background-color: #FF9800;
            color: #FFF;
        }
    </style>
</head>
<body>
    <?php if (isLoggedIn()): ?>
        <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
            <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="index.php">Sunrise Edu Hub Admin</a>
            <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="w-100"></div>
            <div class="navbar-nav">
                <div class="nav-item text-nowrap">
                    <span class="nav-link px-3">Welcome, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>
            <div class="navbar-nav">
                <div class="nav-item text-nowrap">
                    <a class="nav-link px-3" href="index.php?page=logout">Sign out</a>
                </div>
            </div>
            <button id="dark-mode-toggle" class="material-icons" aria-label="Toggle dark mode">dark_mode</button>
        </header>
        
        <div class="container-fluid">
            <div class="row">
                <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                    <div class="position-sticky pt-3 sidebar-sticky">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'dashboard' ? 'active' : ''; ?>" href="index.php">
                                    <i class="material-icons">dashboard</i>
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'blogs' ? 'active' : ''; ?>" href="index.php?page=blogs">
                                    <i class="material-icons">article</i>
                                    Blogs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'news' ? 'active' : ''; ?>" href="index.php?page=news">
                                    <i class="material-icons">newspaper</i>
                                    News
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'marquee' ? 'active' : ''; ?>" href="index.php?page=marquee">
                                    <i class="material-icons">announcement</i>
                                    Marquee Updates
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'achievements' ? 'active' : ''; ?>" href="index.php?page=achievements">
                                    <i class="material-icons">emoji_events</i>
                                    Achievements
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'testimonials' ? 'active' : ''; ?>" href="index.php?page=testimonials">
                                    <i class="material-icons">format_quote</i>
                                    Testimonials
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'carousel' ? 'active' : ''; ?>" href="index.php?page=carousel">
                                    <i class="material-icons">image</i>
                                    Image Carousel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'seo' ? 'active' : ''; ?>" href="index.php?page=seo">
                                    <i class="material-icons">search</i>
                                    SEO Settings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $page == 'statistics' ? 'active' : ''; ?>" href="index.php?page=statistics">
                                    <i class="material-icons">analytics</i>
                                    Visitor Statistics
                                </a>
                            </li>
                        </ul>
                        
                        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                            <span>Filter by Institution</span>
                        </h6>
                        <ul class="nav flex-column mb-2">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $institution == 'all' ? 'active' : ''; ?>" href="index.php?page=<?php echo $page; ?>&institution=all">
                                    <i class="material-icons">view_list</i>
                                    All Institutions
                                </a>
                            </li>
                            <?php foreach ($institutions as $key => $value): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $institution == $key ? 'active' : ''; ?>" href="index.php?page=<?php echo $page; ?>&institution=<?php echo $key; ?>">
                                        <i class="material-icons">school</i>
                                        <?php echo $value; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </nav>
                
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert alert-<?php echo isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; ?> alert-dismissible fade show mt-3" role="alert">
                            <?php echo $_SESSION['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
                    <?php endif; ?>
                    
                    <?php include($contentFile); ?>
                </main>
            </div>
        </div>
    <?php else: ?>
        <div class="container py-5">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0 text-center">Sunrise Edu Hub Admin</h4>
                        </div>
                        <div class="card-body">
                            <form action="index.php" method="post">
                                <input type="hidden" name="action" value="login">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Login</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-center text-muted">
                            <small>Default: admin / 1234</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dark mode script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', function() {
                    document.body.classList.toggle('dark-mode');
                    
                    if (document.body.classList.contains('dark-mode')) {
                        localStorage.setItem('dark-mode', 'enabled');
                        document.documentElement.setAttribute('data-bs-theme', 'dark');
                    } else {
                        localStorage.setItem('dark-mode', 'disabled');
                        document.documentElement.setAttribute('data-bs-theme', 'light');
                    }
                });
                
                if (localStorage.getItem('dark-mode') === 'enabled') {
                    document.body.classList.add('dark-mode');
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                }
            }
        });
    </script>
</body>
</html>