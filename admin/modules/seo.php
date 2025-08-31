<?php
// Use absolute paths to avoid path issues
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_utils.php';

// Handle form submission for updating SEO settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_seo') {
    $site_title = sanitize($_POST['site_title']);
    $meta_description = sanitize($_POST['meta_description']);
    $meta_keywords = sanitize($_POST['meta_keywords']);
    $og_title = sanitize($_POST['og_title']);
    $og_description = sanitize($_POST['og_description']);
    $twitter_title = sanitize($_POST['twitter_title']);
    $twitter_description = sanitize($_POST['twitter_description']);
    $analytics_code = $_POST['analytics_code']; // Don't sanitize analytics code as it may contain script tags
    $institution = isset($_POST['institution']) ? sanitize($_POST['institution']) : 'main';
    
    $conn = getDbConnection();
    
    // Check if SEO settings exist for this institution
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM seo_settings WHERE institution = ?");
    $stmt->bind_param("s", $institution);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['count'];
    
    if ($count > 0) {
        // Update existing settings
        $stmt = $conn->prepare("UPDATE seo_settings SET site_title = ?, meta_description = ?, meta_keywords = ?, 
            og_title = ?, og_description = ?, twitter_title = ?, twitter_description = ?, analytics_code = ?, updated_at = NOW()
            WHERE institution = ?");
        $stmt->bind_param("sssssssss", $site_title, $meta_description, $meta_keywords, $og_title, $og_description, 
            $twitter_title, $twitter_description, $analytics_code, $institution);
    } else {
        // Insert new settings
        $stmt = $conn->prepare("INSERT INTO seo_settings (site_title, meta_description, meta_keywords, og_title, 
            og_description, twitter_title, twitter_description, analytics_code, institution, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sssssssss", $site_title, $meta_description, $meta_keywords, $og_title, $og_description, 
            $twitter_title, $twitter_description, $analytics_code, $institution);
    }
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "SEO settings updated successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../index.php?page=seo&institution=' . $institution);
    exit();
}

// Get current SEO settings
$institution = isset($_GET['institution']) ? $_GET['institution'] : 'main';
$conn = getDbConnection();
$seo_settings = null;

// First, ensure the table exists
try {
    $tableExists = $conn->query("SHOW TABLES LIKE 'seo_settings'")->num_rows > 0;
    
    if (!$tableExists) {
        // Create the table if it doesn't exist
        $conn->query("CREATE TABLE IF NOT EXISTS seo_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            site_title VARCHAR(255) NOT NULL,
            meta_description TEXT,
            meta_keywords TEXT,
            og_title VARCHAR(255),
            og_description TEXT,
            twitter_title VARCHAR(255),
            twitter_description TEXT,
            analytics_code TEXT,
            institution VARCHAR(50) DEFAULT 'main',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY (institution)
        )");
    }
} catch (Exception $e) {
    // If there's an error creating the table, we'll continue and use default values
}

$stmt = $conn->prepare("SELECT * FROM seo_settings WHERE institution = ? LIMIT 1");
$stmt->bind_param("s", $institution);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $seo_settings = $result->fetch_assoc();
}
$stmt->close();
$conn->close();

// Default values if no settings exist
if (!$seo_settings) {
    $seo_settings = [
        'site_title' => 'Sunrise Edu Hub',
        'meta_description' => 'Educational institution providing quality education and resources',
        'meta_keywords' => 'education, learning, school, college, university, courses',
        'og_title' => 'Sunrise Edu Hub',
        'og_description' => 'Educational institution providing quality education and resources',
        'twitter_title' => 'Sunrise Edu Hub',
        'twitter_description' => 'Educational institution providing quality education and resources',
        'analytics_code' => '',
        'institution' => $institution
    ];
}

// Function to safely output values with htmlspecialchars
function safeEcho($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-search"></i> 
            SEO Settings <?php echo $institution !== 'all' && $institution !== 'main' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">SEO Settings for <?php echo ucfirst($institution); ?></h6>
        </div>
        <div class="card-body">
            <form action="../index.php?page=seo" method="POST">
                <input type="hidden" name="action" value="update_seo">
                <input type="hidden" name="institution" value="<?php echo $institution; ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="site_title" class="form-label">Site Title</label>
                            <input type="text" class="form-control" id="site_title" name="site_title" value="<?php echo safeEcho($seo_settings['site_title']); ?>" required>
                            <div class="form-text">The title that appears in browser tabs and search results.</div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Meta Tags</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="3"><?php echo safeEcho($seo_settings['meta_description']); ?></textarea>
                            <div class="form-text">A brief description of the site for search engines (150-160 characters recommended).</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <textarea class="form-control" id="meta_keywords" name="meta_keywords" rows="3"><?php echo safeEcho($seo_settings['meta_keywords']); ?></textarea>
                            <div class="form-text">Comma-separated keywords related to your site.</div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Open Graph (Social Media)</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="og_title" class="form-label">OG Title</label>
                            <input type="text" class="form-control" id="og_title" name="og_title" value="<?php echo safeEcho($seo_settings['og_title']); ?>">
                            <div class="form-text">Title that appears when sharing on Facebook, LinkedIn, etc.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="og_description" class="form-label">OG Description</label>
                            <textarea class="form-control" id="og_description" name="og_description" rows="3"><?php echo safeEcho($seo_settings['og_description']); ?></textarea>
                            <div class="form-text">Description that appears when sharing on Facebook, LinkedIn, etc.</div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Twitter Card</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="twitter_title" class="form-label">Twitter Title</label>
                            <input type="text" class="form-control" id="twitter_title" name="twitter_title" value="<?php echo safeEcho($seo_settings['twitter_title']); ?>">
                            <div class="form-text">Title that appears when sharing on Twitter.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="twitter_description" class="form-label">Twitter Description</label>
                            <textarea class="form-control" id="twitter_description" name="twitter_description" rows="3"><?php echo safeEcho($seo_settings['twitter_description']); ?></textarea>
                            <div class="form-text">Description that appears when sharing on Twitter.</div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Analytics</h5>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="analytics_code" class="form-label">Analytics Tracking Code</label>
                            <textarea class="form-control" id="analytics_code" name="analytics_code" rows="5"><?php echo safeEcho($seo_settings['analytics_code']); ?></textarea>
                            <div class="form-text">Paste your Google Analytics or other tracking code here.</div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save SEO Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <h5>Google Search Result Preview</h5>
                <div class="border p-3 rounded">
                    <div class="text-primary" style="font-size: 18px;"><?php echo safeEcho($seo_settings['site_title']); ?></div>
                    <div class="text-success small">www.yourwebsite.com</div>
                    <div class="text-muted small"><?php echo safeEcho(substr($seo_settings['meta_description'] ?? '', 0, 160)); ?></div>
                </div>
            </div>
            
            <div class="mb-4">
                <h5>Facebook/LinkedIn Preview</h5>
                <div class="border p-3 rounded">
                    <div class="small text-muted mb-1">YOURWEBSITE.COM</div>
                    <div class="fw-bold"><?php echo safeEcho($seo_settings['og_title']); ?></div>
                    <div class="small"><?php 
                        $ogDesc = $seo_settings['og_description'] ?? '';
                        echo safeEcho(substr($ogDesc, 0, 100)) . (strlen($ogDesc) > 100 ? '...' : ''); 
                    ?></div>
                </div>
            </div>
            
            <div class="mb-4">
                <h5>Twitter Preview</h5>
                <div class="border p-3 rounded">
                    <div class="fw-bold"><?php echo safeEcho($seo_settings['twitter_title']); ?></div>
                    <div class="small"><?php 
                        $twitterDesc = $seo_settings['twitter_description'] ?? '';
                        echo safeEcho(substr($twitterDesc, 0, 100)) . (strlen($twitterDesc) > 100 ? '...' : ''); 
                    ?></div>
                    <div class="small text-muted mt-1">yourwebsite.com</div>
                </div>
            </div>
        </div>
    </div>
</div>