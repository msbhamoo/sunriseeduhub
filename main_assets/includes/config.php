<?php
// Define root path for the website
$isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || 
               strpos($_SERVER['HTTP_HOST'], 'wamp64') !== false;

// Set the root path based on environment
$rootPath = $isLocalhost ? '/sunrise' : '';

// Page titles and meta information
$page_meta = [
    'index.php' => [
        'title' => 'Best CBSE School in Sikar Rajasthan | Sunrise Edu Group – 100 % Board Results 2025',
        'description' => 'Sunrise Edu Group is the top CBSE school & NEET/JEE coaching hub in Sikar, Rajasthan. 100 % board results, 90 % NEET selection, 85 % JEE success. Admissions open 2025-26.'
    ],
    'admissions.php' => [
        'title' => 'Admissions 2025-26 | Sunrise Edu Group - Apply Now',
        'description' => 'Apply for admissions 2025-26 at Sunrise Edu Group. CBSE school, NEET/JEE coaching, and more. Limited seats available.'
    ],
    'achievements.php' => [
        'title' => 'Our Achievements | Sunrise Edu Group - Excellence in Education',
        'description' => 'Discover our outstanding achievements - 100% board results, high selection rates in NEET/JEE, and numerous academic accolades.'
    ],
    'resources.php' => [
        'title' => 'Educational Resources | Sunrise Edu Group',
        'description' => 'Access study materials, e-learning resources, and academic support for CBSE, NEET, and JEE preparation.'
    ],
    'contact.php' => [
        'title' => 'Contact Us | Sunrise Edu Group - Get in Touch',
        'description' => 'Contact Sunrise Edu Group for admissions, inquiries, and support. Visit our campus in Sikar, Rajasthan.'
    ],
    'institutions.php' => [
        'title' => 'Our Institutions | Sunrise Edu Group - Educational Excellence',
        'description' => 'Explore our various institutions - CBSE School, Coaching Institute, and more. Quality education in Sikar, Rajasthan.'
    ]
];

// Get current page title and description
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_meta[$current_page]['title'] ?? 'Sunrise Edu Group';
$page_description = $page_meta[$current_page]['description'] ?? 'Quality education in Sikar, Rajasthan';
?>
