<?php
include 'includes/config.php';
include_once('admin/config.php');
include_once('admin/db_utils.php');

// Pagination settings
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 9;
$offset = ($page - 1) * $per_page;

$blogs = [];
$total_blogs = 0;
$categories = [];

try {
    $conn = getConnection();
    
    // Get total count of visible blogs
    $result = $conn->query("SELECT COUNT(*) as count FROM blogs WHERE is_visible = 1");
    $row = $result->fetch_assoc();
    $total_blogs = $row['count'];
    
    // Calculate total pages
    $total_pages = ceil($total_blogs / $per_page);
    
    // Ensure current page is within valid range
    $page = max(1, min($page, $total_pages));
    
    // Get blogs for current page
    $stmt = $conn->prepare("
        SELECT * FROM blogs 
        WHERE is_visible = 1 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $blogs = [];
    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }
    
    // Get institutions for filter
    $result = $conn->query("
        SELECT DISTINCT institution 
        FROM blogs 
        WHERE is_visible = 1 
        AND institution IS NOT NULL
    ");
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        if ($row['institution']) {
            $categories[] = $row['institution'];
        }
    }
    
    $conn->close();
} catch (mysqli_sql_exception $e) {
    error_log("Error fetching blogs: " . $e->getMessage());
    $error = "Unable to load blog posts at the moment.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Sunrise Edu Group</title>
    <meta name="description" content="Read our latest blog posts about education, learning tips, and academic insights.">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $rootPath; ?>/static/css/style.css">

    <style>
        .blog-card {
            height: 100%;
            transition: transform 0.3s ease;
        }
        .blog-card:hover {
            transform: translateY(-5px);
        }
        .blog-card img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Blog Listing -->
    <section class="py-5">
        <div class="container">
            <h1 class="text-center mb-5">Our Blog</h1>

            <?php if (!empty($categories)): ?>
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <a href="<?php echo $rootPath; ?>/blogs.php" class="btn <?php echo !isset($_GET['category']) ? 'btn-primary' : 'btn-outline-primary'; ?>">
                            All
                        </a>
                        <?php foreach ($categories as $category): ?>
                        <a href="<?php echo $rootPath; ?>/blogs.php?category=<?php echo urlencode($category); ?>" 
                           class="btn <?php echo (isset($_GET['category']) && $_GET['category'] === $category) ? 'btn-primary' : 'btn-outline-primary'; ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($blogs as $blog): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card blog-card h-100 shadow-sm">
                                <?php if (!empty($blog['image_path'])): ?>
                                <img src="<?php echo $rootPath; ?>/admin/uploads/<?php echo htmlspecialchars($blog['image_path']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($blog['title']); ?>">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="<?php echo $rootPath; ?>/blog.php?id=<?php echo $blog['id']; ?>" class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($blog['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted">
                                        <?php echo htmlspecialchars(substr(strip_tags($blog['description']), 0, 150)) . '...'; ?>
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            <?php echo date('M d, Y', strtotime($blog['created_at'])); ?>
                                        </small>
                                        <div>
                                            <?php if (!empty($blog['category'])): ?>
                                            <span class="badge bg-primary me-1"><?php echo htmlspecialchars($blog['category']); ?></span>
                                            <?php endif; ?>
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
                                            ?>">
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
                                                <?php 
                                                $institution_names = [
                                                    'school' => 'Sunrise School',
                                                    'college' => 'Sunrise College',
                                                    'pharmacy' => 'Pharmacy College',
                                                    'foundation' => 'Career Academy',
                                                    'main' => 'Sunrise Group'
                                                ];
                                                echo htmlspecialchars($institution_names[$blog['institution']] ?? $blog['institution']); 
                                                ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                <nav aria-label="Blog pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo ($page - 1); ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo ($page + 1); ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
