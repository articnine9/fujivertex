<?php
header("Content-Type: application/xml; charset=utf-8");

$domain = "https://www.fujivertex.com";

// Recursive function to scan folders
function scanDirRecursively($dir) {
    $result = [];
    $files = scandir($dir);

    foreach ($files as $file) {
        if ($file != "." && $file != "..") {
            $path = $dir . "/" . $file;
            if (is_dir($path)) {
                $result = array_merge($result, scanDirRecursively($path));
            } elseif (pathinfo($file, PATHINFO_EXTENSION) == "html") {
                $result[] = $path;
            }
        }
    }
    return $result;
}

// Files to exclude
$excludeFiles = [
    "./404.html",
    "./assets/css/plugins/img/ui-icons_444444_256x240.html",
    "./assets/css/plugins/img/ui-icons_555555_256x240.html",
    "./assets/css/plugins/img/ui-icons_777620_256x240.html",
    "./assets/css/plugins/img/ui-icons_777777_256x240.html",
    "./assets/css/plugins/img/ui-icons_cc0000_256x240.html",
    "./assets/css/plugins/img/ui-icons_ffffff_256x240.html"
];

$files = scanDirRecursively(".");

// Remove excluded files
$files = array_diff($files, $excludeFiles);

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// Add homepage
echo "<url>
  <loc>$domain/</loc>
  <lastmod>" . date("Y-m-d") . "</lastmod>
  <priority>1.0</priority>
</url>";

foreach ($files as $file) {
    //$url = str_replace("./", "", $file);
$url = str_replace(['\\', './', '.html'], ['/', '', ''], $file);
    echo "<url>
      <loc>$domain/$url</loc>
      <lastmod>" . date("Y-m-d", filemtime($file)) . "</lastmod>
      <priority>0.8</priority>
    </url>";
}

echo "</urlset>";
?>