<?php
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Main Website Sitemap -->
    <sitemap>
        <loc>https://www.sunriseeduhub.com/main-sitemap.xml</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    </sitemap>
    
    <!-- School Section Sitemap -->
    <sitemap>
        <loc>https://www.sunriseeduhub.com/school/sitemap.xml</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    </sitemap>
    
    <!-- College Section Sitemap -->
    <sitemap>
        <loc>https://www.sunriseeduhub.com/college/sitemap.xml</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    </sitemap>
    
    <!-- Pharmacy Section Sitemap -->
    <sitemap>
        <loc>https://www.sunriseeduhub.com/pharmacy/sitemap.xml</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    </sitemap>
    
    <!-- Foundation Section Sitemap -->
    <sitemap>
        <loc>https://www.sunriseeduhub.com/foundation/sitemap.xml</loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    </sitemap>
</sitemapindex>
