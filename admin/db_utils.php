<?php
/**
 * Database utilities for Sunrise Edu Hub Admin Panel
 * Contains common database operations for all modules
 */

require_once 'config.php';

/**
 * Get active marquee updates for display
 */
function getActiveMarqueeUpdates() {
    $conn = getConnection();
    $query = "SELECT title, description, institution FROM marquee_updates 
              WHERE is_visible = 1 
              ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    $updates = array();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $updates[] = $row;
        }
    }
    
    $conn->close();
    return $updates;
}

/**
 * Get dashboard metrics
 * 
 * @param string $institution Filter by specific institution or 'all'
 * @return array Metrics for all modules
 */
function getDashboardMetrics($institution = 'all') {
    $conn = getConnection();
    $metrics = [];
    $tables = ['blogs', 'news', 'marquee_updates', 'achievements', 'testimonials', 'carousel'];
    
    foreach ($tables as $table) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        if ($institution !== 'all') {
            $sql .= " WHERE institution = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $institution);
        } else {
            $stmt = $conn->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $metrics[$table] = $row['count'];
        $stmt->close();
    }
    
    // Get total views for blogs and news
    if ($institution !== 'all') {
        $sql = "SELECT SUM(views) as total_views FROM blogs WHERE institution = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $institution);
    } else {
        $sql = "SELECT SUM(views) as total_views FROM blogs";
        $stmt = $conn->prepare($sql);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $metrics['blog_views'] = $row['total_views'] ?: 0;
    $stmt->close();
    
    if ($institution !== 'all') {
        $sql = "SELECT SUM(views) as total_views FROM news WHERE institution = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $institution);
    } else {
        $sql = "SELECT SUM(views) as total_views FROM news";
        $stmt = $conn->prepare($sql);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $metrics['news_views'] = $row['total_views'] ?: 0;
    $stmt->close();
    
    $conn->close();
    return $metrics;
}

/**
 * Generic function to add new content
 * 
 * @param string $table Table name
 * @param array $data Associative array of data
 * @return bool|string True on success, error message on failure
 */
function addContent($table, $data) {
    $conn = getConnection();
    
    $columns = implode(", ", array_keys($data));
    $placeholders = implode(", ", array_fill(0, count($data), "?"));
    
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return "Error preparing statement: " . $conn->error;
    }
    
    $types = '';
    $values = [];
    
    foreach ($data as $value) {
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_float($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $values[] = $value;
    }
    
    // Bind parameters dynamically
    $bindParams = [$stmt, $types];
    for ($i = 0; $i < count($values); $i++) {
        $bindParams[] = &$values[$i];
    }
    
    call_user_func_array('mysqli_stmt_bind_param', $bindParams);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return true;
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        return "Error: " . $error;
    }
}

/**
 * Generic function to get all content
 * 
 * @param string $table Table name
 * @param string $institution Filter by institution or 'all'
 * @return array Array of records
 */
function getAllContent($table, $institution = 'all') {
    $conn = getConnection();
    
    $sql = "SELECT * FROM $table";
    if ($institution !== 'all') {
        $sql .= " WHERE institution = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $institution);
    } else {
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $records;
}

/**
 * Generic function to delete content
 * 
 * @param string $table Table name
 * @param int $id Record ID
 * @return bool|string True on success, error message on failure
 */
function deleteContent($table, $id) {
    $conn = getConnection();
    
    // Get file path before deletion if it exists
    $filePath = null;
    if ($table == 'blogs' || $table == 'news' || $table == 'achievements' || $table == 'testimonials') {
        $stmt = $conn->prepare("SELECT image_path FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $filePath = $row['image_path'];
        }
        $stmt->close();
    }
    
    // Delete record
    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $success = $stmt->execute();
    $error = $stmt->error;
    
    $stmt->close();
    $conn->close();
    
    // Delete file if it exists
    if ($success && $filePath && !empty($filePath)) {
        $fullPath = UPLOAD_DIR . $filePath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
    
    return $success ? true : "Error: " . $error;
}

/**
 * Get a single record by ID
 * 
 * @param string $table Table name
 * @param int $id Record ID
 * @return array|bool Record array or false if not found
 */
function getContentById($table, $id) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT * FROM $table WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $record;
}

/**
 * Toggle visibility of content
 * 
 * @param string $table Table name
 * @param int $id Record ID
 * @param int $visibility 0 or 1
 * @return bool|string True on success, error message on failure
 */
function toggleVisibility($table, $id, $visibility) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("UPDATE $table SET is_visible = ? WHERE id = ?");
    $stmt->bind_param("ii", $visibility, $id);
    
    $success = $stmt->execute();
    $error = $stmt->error;
    
    $stmt->close();
    $conn->close();
    
    return $success ? true : "Error: " . $error;
}

/**
 * Increment view counter for a blog or news item
 * 
 * @param string $table Table name (blogs or news)
 * @param int $id Record ID
 * @return bool True on success, false on failure
 */
function incrementViews($table, $id) {
    if ($table !== 'blogs' && $table !== 'news') {
        return false;
    }
    
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE $table SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $success;
}

/**
 * Get SEO settings for an institution
 * 
 * @param string $institution Institution code
 * @return array|bool SEO settings or false if not found
 */
function getSeoSettings($institution) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT * FROM seo_settings WHERE institution = ?");
    $stmt->bind_param("s", $institution);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $settings = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $settings;
}

/**
 * Save SEO settings for an institution
 * 
 * @param string $institution Institution code
 * @param array $data SEO settings data
 * @return bool|string True on success, error message on failure
 */
function saveSeoSettings($institution, $data) {
    $conn = getConnection();
    
    // Check if settings exist for this institution
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM seo_settings WHERE institution = ?");
    $stmt->bind_param("s", $institution);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $exists = $row['count'] > 0;
    $stmt->close();
    
    if ($exists) {
        // Update existing settings
        $sql = "UPDATE seo_settings SET 
                site_title = ?, 
                meta_description = ?, 
                meta_keywords = ?, 
                og_title = ?, 
                og_description = ?, 
                og_image = ?, 
                twitter_card = ? 
                WHERE institution = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssss",
            $data['site_title'],
            $data['meta_description'],
            $data['meta_keywords'],
            $data['og_title'],
            $data['og_description'],
            $data['og_image'],
            $data['twitter_card'],
            $institution
        );
    } else {
        // Insert new settings
        $sql = "INSERT INTO seo_settings 
                (institution, site_title, meta_description, meta_keywords, og_title, og_description, og_image, twitter_card) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssss",
            $institution,
            $data['site_title'],
            $data['meta_description'],
            $data['meta_keywords'],
            $data['og_title'],
            $data['og_description'],
            $data['og_image'],
            $data['twitter_card']
        );
    }
    
    $success = $stmt->execute();
    $error = $stmt->error;
    
    $stmt->close();
    $conn->close();
    
    return $success ? true : "Error: " . $error;
}

/**
 * Reorder carousel items
 * 
 * @param int $id Item ID
 * @param int $direction 1 for up, -1 for down
 * @param string $institution Institution filter
 * @return bool|string True on success, error message on failure
 */
function reorderCarousel($id, $direction, $institution = 'all') {
    $conn = getConnection();
    
    // Get current item
    $stmt = $conn->prepare("SELECT id, display_order, institution FROM carousel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current = $result->fetch_assoc();
    $stmt->close();
    
    if (!$current) {
        $conn->close();
        return "Item not found";
    }
    
    // Find adjacent item
    if ($direction > 0) {
        // Moving up (decreasing order number)
        $sql = "SELECT id, display_order FROM carousel WHERE display_order < ? ";
        if ($institution !== 'all') {
            $sql .= "AND institution = ? ";
        }
        $sql .= "ORDER BY display_order DESC LIMIT 1";
        
        $stmt = $conn->prepare($sql);
        if ($institution !== 'all') {
            $stmt->bind_param("is", $current['display_order'], $institution);
        } else {
            $stmt->bind_param("i", $current['display_order']);
        }
    } else {
        // Moving down (increasing order number)
        $sql = "SELECT id, display_order FROM carousel WHERE display_order > ? ";
        if ($institution !== 'all') {
            $sql .= "AND institution = ? ";
        }
        $sql .= "ORDER BY display_order ASC LIMIT 1";
        
        $stmt = $conn->prepare($sql);
        if ($institution !== 'all') {
            $stmt->bind_param("is", $current['display_order'], $institution);
        } else {
            $stmt->bind_param("i", $current['display_order']);
        }
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $adjacent = $result->fetch_assoc();
    $stmt->close();
    
    if (!$adjacent) {
        $conn->close();
        return "Cannot move item further";
    }
    
    // Swap display_order values
    $conn->begin_transaction();
    
    try {
        // Update current item
        $stmt = $conn->prepare("UPDATE carousel SET display_order = ? WHERE id = ?");
        $stmt->bind_param("ii", $adjacent['display_order'], $current['id']);
        $stmt->execute();
        $stmt->close();
        
        // Update adjacent item
        $stmt = $conn->prepare("UPDATE carousel SET display_order = ? WHERE id = ?");
        $stmt->bind_param("ii", $current['display_order'], $adjacent['id']);
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();
        $conn->close();
        return true;
        
    } catch (Exception $e) {
        $conn->rollback();
        $conn->close();
        return "Error: " . $e->getMessage();
    }
}
?>