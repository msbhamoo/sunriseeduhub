<?php
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

    <!-- Main Pages -->
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/about.php</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/courses.php</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/admissions.php</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/facilities.php</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>https://www.sunrisepharmacy.edu.in/contact.php</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <?php
    // Add dynamic blog posts
    require_once 'admin/config.php';
    require_once 'admin/db_utils.php';

    try {
        $conn = getConnection();
        $query = "SELECT id, title, updated_at FROM blogs WHERE is_visible = 1 ORDER BY created_at DESC";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            $lastmod = date('Y-m-d', strtotime($row['updated_at']));
            echo "    <url>\n";
            echo "        <loc>https://www.sunrisepharmacy.edu.in/blog.php?id=" . $row['id'] . "</loc>\n";
            echo "        <lastmod>" . $lastmod . "</lastmod>\n";
            echo "        <changefreq>monthly</changefreq>\n";
            echo "        <priority>0.6</priority>\n";
            echo "    </url>\n";
        }

        $conn = null;
    } catch (Exception $e) {
        error_log("Error generating sitemap: " . $e->getMessage());
    }
    ?>

</urlset>
