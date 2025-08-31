<?php
include 'includes/config.php';
include_once('admin/config.php');
include_once('admin/db_utils.php');

$blog_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$blog = null;

try {
    $conn = getConnection();
    
    // Get the blog post
    $stmt = $conn->prepare("
        SELECT * FROM blogs 
        WHERE id = ? AND is_visible = TRUE
    ");
    $stmt->bind_param("i", $blog_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $blog = $result->fetch_assoc();

    if ($blog) {
        // Update view count
        $stmt = $conn->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?");
        $stmt->bind_param("i", $blog_id);
        $stmt->execute();
    }
    
    $conn->close();
} catch (mysqli_sql_exception $e) {
    error_log("Error fetching blog: " . $e->getMessage());
    $error = "Unable to load the blog post at the moment.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $blog ? htmlspecialchars($blog['title']) . ' - ' : ''; ?>Sunrise Edu Group</title>
    
    <?php if ($blog): ?>
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($blog['description'] ?? $blog['content'] ?? ''), 0, 160)); ?>">
    <?php endif; ?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $rootPath; ?>/static/css/style.css">
    <style>
        /* Blog post styles */
        p {
    color: #000000;
        }
        .blog-post-title {
            color: #1A237E;
        }
        .blog-post-content {
            color: #000000;
        }
        
        .translate-wrapper {
            position: relative;
            background: linear-gradient(135deg, #1A237E, #283593);
            padding: 10px 0;
            margin-bottom: 20px;
        }
        .translate-container {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .translate-label {
            color: white;
            margin-right: 15px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        .translate-label i {
            margin-right: 8px;
        }
        .google-translate {
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 10px;
            border-radius: 4px;
            backdrop-filter: blur(10px);
        }
        .google-translate .goog-te-combo {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 5px 25px 5px 10px;
            border-radius: 4px;
            appearance: none;
            cursor: pointer;
            outline: none;
            font-size: 0.9rem;
        }
        .google-translate .goog-te-combo option {
            background: #1A237E;
            color: white;
        }
        .skiptranslate {
            display: inline-block;
        }
        .goog-te-banner-frame {
            display: none !important;
        }
        body {
            top: 0 !important;
        }
        @media (max-width: 768px) {
            .translate-container {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Google Translate Element -->
    <div class="translate-wrapper">
        <div class="translate-container">
            <div class="translate-label">
                <i class="fas fa-language"></i>
                Select Language:
            </div>
            <div class="google-translate" id="google_translate_element"></div>
        </div>
    </div>
    
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,hi',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
        
        // Remove the Google Translate top bar
        document.addEventListener('DOMContentLoaded', function() {
            const removeGoogleBar = () => {
                const iframe = document.querySelector('.goog-te-banner-frame');
                if (iframe) {
                    iframe.style.display = 'none';
                }
                document.body.style.top = '0px';
            };
            
            setTimeout(removeGoogleBar, 2000);
        });
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Blog Content -->
    <section class="py-5">
        <div class="container">
            <?php if ($blog): ?>
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo $rootPath; ?>/">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo $rootPath; ?>/blogs.php">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($blog['title']); ?></li>
                    </ol>
                </nav>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <article class="blog-post">
                            <?php if (!empty($blog['image'])): ?>
                            <img src="<?php echo $rootPath; ?>/admin/uploads/<?php echo htmlspecialchars($blog['image']); ?>" 
                                 class="img-fluid rounded mb-4" 
                                 alt="<?php echo htmlspecialchars($blog['title']); ?>">
                            <?php endif; ?>

                            <h1 class="blog-post-title mb-3"><?php echo htmlspecialchars($blog['title']); ?></h1>
                            
                            <div class="blog-post-meta mb-4">
                                <span class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    <?php echo date('M d, Y', strtotime($blog['created_at'])); ?>
                                </span>
                                <?php if (!empty($blog['author'])): ?>
                                <span class="text-muted ms-3">
                                    <i class="fas fa-user me-1"></i>
                                    <?php echo htmlspecialchars($blog['author']); ?>
                                </span>
                                <?php endif; ?>
                                <?php if (!empty($blog['category'])): ?>
                                <span class="badge bg-primary ms-3"><?php echo htmlspecialchars($blog['category']); ?></span>
                                <?php endif; ?>

                                <?php if (!empty($blog['institution'])): ?>
                                <span class="badge ms-3 <?php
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

                            <div class="blog-post-content">
                                <?php 
                                $content = $blog['description'] ?? $blog['content'] ?? '';
                                echo $content; // Display raw HTML content from CKEditor
                                ?>
                            </div>

                            <?php if (!empty($blog['tags'])): ?>
                            <div class="blog-post-tags mt-4">
                                <h5>Tags:</h5>
                                <?php
                                $tags = explode(',', $blog['tags']);
                                foreach ($tags as $tag): ?>
                                    <span class="badge bg-secondary me-1"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </article>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <h2>Blog Post Not Found</h2>
                    <p>The blog post you're looking for doesn't exist or has been removed.</p>
                    <a href="<?php echo $rootPath; ?>/blogs.php" class="btn btn-primary">View All Posts</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
