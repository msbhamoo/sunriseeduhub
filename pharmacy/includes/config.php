<?php
// Database Configuration
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['SERVER_NAME'] === 'localhost') {
    // Local environment
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'sunrise_edu_hub');
} else {
    // Production server environment
    define('DB_HOST', '118.139.181.71');
    define('DB_USER', 'adminsips');
    define('DB_PASS', '(Admin@123)');
    define('DB_NAME', 'sips');
}
// College Statistics
$college_stats = [
    'students_enrolled' => 500,
    'expert_faculty' => 25,
    'modern_labs' => 15,
    'years_of_excellence' => 3,
    'placement_rate' => 95,
    'highest_package' => 6,
    'recruiters' => 40,
    'internships' => 150
];

// SEO Configuration
$seo_config = [
    'site_name' => 'Sunrise Pharmacy College',
    'site_description' => 'Leading pharmacy education institution in Rajasthan offering PCI-approved D.Pharm and B.Pharm programs.',
    'site_keywords' => 'pharmacy college, D.Pharm, B.Pharm, PCI approved, Rajasthan, pharmaceutical education',
    'primary_color' => '#0d6efd',
    'contact_email' => 'admissions@sunrisepharmacy.edu.in',
    'contact_phone' => '+91-1234567890',
    'address' => 'Nechhwa, Sikar, Rajasthan, India',
    'social_media' => [
        'facebook' => 'https://facebook.com/sunrisepharmacy',
        'instagram' => 'https://instagram.com/sunrisepharmacy',
        'linkedin' => 'https://linkedin.com/company/sunrisepharmacy'
    ]
];

// Course Information
$courses = [
    'dpharm' => [
        'name' => 'D.Pharm',
        'duration' => '2 Years',
        'seats' => 60,
        'eligibility' => '10+2 with PCM/PCB',
        'brochure_url' => 'public/brochures/dpharm_2025.pdf'
    ],
    'bpharm' => [
        'name' => 'B.Pharm',
        'duration' => '4 Years',
        'seats' => 100,
        'eligibility' => '10+2 with PCM/PCB',
        'brochure_url' => 'public/brochures/bpharm_2025.pdf'
    ]
];

// Initialize Database Connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    error_log("Connection failed: " . $e->getMessage());
    $pdo = null;
}
?>
