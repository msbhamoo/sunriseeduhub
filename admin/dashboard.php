<?php
// Dashboard metrics
$totalBlogs = getTotalBlogs();
$totalNews = getTotalNews();
$totalUsers = getTotalUsers();
$totalVisitors = getTotalVisitors();

// Get recent content
$conn = getDbConnection();
$recentBlogs = [];
$recentNews = [];

// Get 5 most recent blogs
$result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 5");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recentBlogs[] = $row;
    }
}

// Get 5 most recent news
$result = $conn->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 5");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recentNews[] = $row;
    }
}

$conn->close();
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </h1>
            <p class="text-muted">Welcome to Sunrise Edu Hub Admin Panel. Overview of your site's key metrics.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card-counter primary">
                <i class="fa fa-newspaper"></i>
                <span class="count-numbers"><?php echo $totalBlogs; ?></span>
                <span class="count-name">Blog Posts</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-counter success">
                <i class="fa fa-file-alt"></i>
                <span class="count-numbers"><?php echo $totalNews; ?></span>
                <span class="count-name">News Articles</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-counter info">
                <i class="fa fa-users"></i>
                <span class="count-numbers"><?php echo $totalUsers; ?></span>
                <span class="count-name">Users</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-counter warning">
                <i class="fa fa-eye"></i>
                <span class="count-numbers"><?php echo $totalVisitors; ?></span>
                <span class="count-name">Total Views</span>
            </div>
        </div>
    </div>

    <!-- Recent Content -->
    <div class="row">
        <!-- Recent Blog Posts -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Blog Posts</h6>
                    <a href="index.php?page=blogs" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (count($recentBlogs) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentBlogs as $blog): ?>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($blog['title']); ?></h6>
                                        <small><?php echo date('M d', strtotime($blog['created_at'])); ?></small>
                                    </div>
                                    <p class="mb-1 text-muted"><?php echo substr(htmlspecialchars($blog['description']), 0, 50) . '...'; ?></p>
                                    <small>By: <?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted mb-0">No blog posts found</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent News Articles -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent News Articles</h6>
                    <a href="index.php?page=news" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (count($recentNews) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentNews as $news): ?>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($news['title']); ?></h6>
                                        <small><?php echo date('M d', strtotime($news['created_at'])); ?></small>
                                    </div>
                                    <p class="mb-1 text-muted"><?php echo substr(htmlspecialchars($news['description']), 0, 50) . '...'; ?></p>
                                    <small>By: <?php echo htmlspecialchars($news['author'] ?? 'Admin'); ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted mb-0">No news articles found</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="index.php?page=blogs" class="btn btn-primary btn-block d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-newspaper me-2"></i> Add New Blog
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="index.php?page=news" class="btn btn-success btn-block d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-file-alt me-2"></i> Add News Article
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="index.php?page=marquee" class="btn btn-info btn-block d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-bullhorn me-2"></i> Add Marquee
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="index.php?page=carousel" class="btn btn-warning btn-block d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-images me-2"></i> Manage Carousel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>