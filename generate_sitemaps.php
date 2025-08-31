<?php
// Script to generate all static sitemaps

// Function to generate sitemap from PHP to XML
function generateSitemap($phpFile, $xmlFile) {
    $sitemapContent = file_get_contents('http://localhost/sunrise/' . $phpFile);
    if ($sitemapContent !== false) {
        file_put_contents(__DIR__ . '/' . $xmlFile, $sitemapContent);
        echo "Generated $xmlFile successfully!\n";
    } else {
        echo "Error generating $xmlFile!\n";
    }
}

// Generate main sitemap index
generateSitemap('sitemap.php', 'sitemap.xml');

// Generate main website sitemap
generateSitemap('main-sitemap.php', 'main-sitemap.xml');

// Generate section sitemaps (these files should exist in their respective directories)
$sections = ['school', 'college', 'pharmacy', 'foundation'];

foreach ($sections as $section) {
    if (file_exists(__DIR__ . "/$section/sitemap.php")) {
        generateSitemap("$section/sitemap.php", "$section/sitemap.xml");
    }
}

// Ping search engines
$sitemapUrl = urlencode('https://www.sunriseeduhub.com/sitemap.xml');
$searchEngines = [
    "https://www.google.com/webmasters/tools/ping?sitemap=",
    "https://www.bing.com/ping?sitemap="
];

foreach ($searchEngines as $engine) {
    $url = $engine . $sitemapUrl;
    file_get_contents($url);
    echo "Pinged sitemap to " . parse_url($engine, PHP_URL_HOST) . "\n";
}

echo "All sitemaps generated and search engines notified!\n";
?>
