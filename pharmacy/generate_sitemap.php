<?php
// Script to generate static sitemap.xml from sitemap.php
$sitemapContent = file_get_contents('http://localhost/sunrise/pharmacy/sitemap.php');

if ($sitemapContent !== false) {
    // Save the content to sitemap.xml
    file_put_contents(__DIR__ . '/sitemap.xml', $sitemapContent);
    echo "Sitemap generated successfully!\n";
} else {
    echo "Error generating sitemap!\n";
}
?>
