<?php
function trackVisit($conn) {
    // For localhost testing, generate a random IP to simulate different visitors
    if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1' || $_SERVER['REMOTE_ADDR'] == '::1') {
        $ip_address = rand(1, 255) . "." . rand(1, 255) . "." . rand(1, 255) . "." . rand(1, 255);
    } else {
        $ip_address = $_SERVER['REMOTE_ADDR'];
    }
    
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $page_url = $_SERVER['REQUEST_URI'];
    $session_id = session_id();
    
    // Determine which section is being visited
    $section = 'main';
    if (strpos($page_url, '/school/') !== false) {
        $section = 'school';
    } elseif (strpos($page_url, '/college/') !== false) {
        $section = 'college';
    } elseif (strpos($page_url, '/foundation/') !== false) {
        $section = 'foundation';
    } elseif (strpos($page_url, '/pharmacy/') !== false) {
        $section = 'pharmacy';
    }
    
    // Determine device type
    $device_type = 'desktop';
    if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $user_agent)) {
        $device_type = 'mobile';
    } else if (preg_match('/tablet|ipad|playbook|silk/i', $user_agent)) {
        $device_type = 'tablet';
    }
    
    // Insert visit log
    $stmt = $conn->prepare("INSERT INTO visitor_logs (ip_address, user_agent, page_url, session_id, device_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $ip_address, $user_agent, $page_url, $session_id, $device_type);
    $stmt->execute();
    
    // Update daily stats
    $today = date('Y-m-d');
    $conn->query("
        INSERT INTO visitor_stats_daily (visit_date, total_visits, unique_visitors, returning_visitors)
        VALUES ('$today', 1, 1, 0)
        ON DUPLICATE KEY UPDATE 
        total_visits = total_visits + 1,
        unique_visitors = unique_visitors + IF(NOT EXISTS(
            SELECT 1 FROM visitor_logs 
            WHERE DATE(visit_time) = '$today' 
            AND ip_address = '$ip_address' 
            AND id != LAST_INSERT_ID()
        ), 1, 0),
        returning_visitors = returning_visitors + IF(EXISTS(
            SELECT 1 FROM visitor_logs 
            WHERE DATE(visit_time) < '$today' 
            AND ip_address = '$ip_address'
        ), 1, 0)
    ");
    
    // Update monthly stats
    $first_of_month = date('Y-m-01');
    $conn->query("
        INSERT INTO visitor_stats_monthly (visit_month, total_visits, unique_visitors, returning_visitors)
        VALUES ('$first_of_month', 1, 1, 0)
        ON DUPLICATE KEY UPDATE 
        total_visits = total_visits + 1,
        unique_visitors = unique_visitors + IF(NOT EXISTS(
            SELECT 1 FROM visitor_logs 
            WHERE DATE_FORMAT(visit_time, '%Y-%m-01') = '$first_of_month' 
            AND ip_address = '$ip_address' 
            AND id != LAST_INSERT_ID()
        ), 1, 0),
        returning_visitors = returning_visitors + IF(EXISTS(
            SELECT 1 FROM visitor_logs 
            WHERE DATE_FORMAT(visit_time, '%Y-%m-01') < '$first_of_month' 
            AND ip_address = '$ip_address'
        ), 1, 0)
    ");
}

function getTotalVisitors() {
    $conn = getConnection();
    
    // Get total unique visitors
    $query = "SELECT COUNT(DISTINCT ip_address) as total FROM visitor_logs";
    $result = $conn->query($query);
    $total = $result->fetch_assoc()['total'];
    
    // Get last 5 visits for debugging
    $debug_query = "SELECT ip_address, page_url, device_type, visit_time 
                   FROM visitor_logs 
                   ORDER BY visit_time DESC 
                   LIMIT 5";
    $debug_result = $conn->query($debug_query);
    $recent_visits = $debug_result->fetch_all(MYSQLI_ASSOC);
    
    $conn->close();
    
    if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1' || $_SERVER['REMOTE_ADDR'] == '::1') {
        // Only show debug info on localhost
        $debug_info = "Recent Visits:\n";
        foreach ($recent_visits as $visit) {
            $debug_info .= sprintf(
                "Time: %s | IP: %s | Page: %s | Device: %s\n",
                $visit['visit_time'],
                $visit['ip_address'],
                $visit['page_url'],
                $visit['device_type']
            );
        }
        // For testing, you can check this in browser console
        echo "<!-- Debug Info:\n" . htmlspecialchars($debug_info) . "-->";
    }
    
    return number_format($total);
}

function getVisitorStats() {
    $conn = getConnection();
    
    // Get today's stats
    $today = date('Y-m-d');
    $result = $conn->query("SELECT * FROM visitor_stats_daily WHERE visit_date = '$today'");
    $today_stats = $result->fetch_assoc();
    
    // Get this month's stats
    $month = date('Y-m-01');
    $result = $conn->query("SELECT * FROM visitor_stats_monthly WHERE visit_month = '$month'");
    $month_stats = $result->fetch_assoc();
    
    // Get popular pages
    $sql = "SELECT page_url, COUNT(*) as visits FROM visitor_logs GROUP BY page_url ORDER BY visits DESC LIMIT 5";
    $result = $conn->query($sql);
    $popular_pages = $result->fetch_all(MYSQLI_ASSOC);
    
    // Get device distribution
    $sql = "SELECT device_type, COUNT(*) as count FROM visitor_logs GROUP BY device_type";
    $result = $conn->query($sql);
    $devices = $result->fetch_all(MYSQLI_ASSOC);
    
    $conn->close();
    
    // Convert stats to expected format
    $today_formatted = $today_stats ? [
        'visits' => $today_stats['total_visits'],
        'unique_visitors' => $today_stats['unique_visitors'],
        'returning_visitors' => $today_stats['returning_visitors']
    ] : ['visits' => 0, 'unique_visitors' => 0, 'returning_visitors' => 0];

    $month_formatted = $month_stats ? [
        'visits' => $month_stats['total_visits'],
        'unique_visitors' => $month_stats['unique_visitors'],
        'returning_visitors' => $month_stats['returning_visitors']
    ] : ['visits' => 0, 'unique_visitors' => 0, 'returning_visitors' => 0];

    return [
        'today' => $today_formatted,
        'month' => $month_formatted,
        'popular_pages' => $popular_pages,
        'devices' => $devices
    ];
}
?>
