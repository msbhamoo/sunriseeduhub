<?php
if (!defined('SITE_ROOT')) {
    require_once __DIR__ . '/bootstrap.php';
}

class VisitorTracker {
    private $pdo;
    private static $instance = null;

    private function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public static function getInstance() {
        global $pdo;
        if (self::$instance === null && isset($pdo)) {
            self::$instance = new self($pdo);
        }
        return self::$instance;
    }

    public function trackVisit() {
        if (!$this->pdo) {
            error_log('Warning: Visitor tracking failed - No database connection');
            return;
        }

        $ip = $this->getIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $page = $_SERVER['REQUEST_URI'];
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $timestamp = date('Y-m-d H:i:s');

        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO visitor_logs 
                (ip_address, user_agent, page_visited, referer, visit_timestamp) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$ip, $userAgent, $page, $referer, $timestamp]);
        } catch(PDOException $e) {
            error_log("Visitor tracking failed: " . $e->getMessage());
        }
    }

    private function getIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    public function getBrowserStats($days = 30) {
        if(!$this->pdo) return [];

        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as visits, 
                       DATE(visit_timestamp) as visit_date 
                FROM visitor_logs 
                WHERE visit_timestamp >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(visit_timestamp)
                ORDER BY visit_date DESC
            ");
            
            $stmt->execute([$days]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Failed to get browser stats: " . $e->getMessage());
            return [];
        }
    }
}

// Initialize tracker only if this file is included directly
if (!defined('VISITOR_TRACKER_INITIALIZED')) {
    define('VISITOR_TRACKER_INITIALIZED', true);
    if ($tracker = VisitorTracker::getInstance()) {
        $tracker->trackVisit();
    }
}
?>
