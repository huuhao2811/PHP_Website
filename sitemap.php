<?php
header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

echo '<url>
        <loc>http://localhost/website_canhan/index.php</loc>
        <priority>1.0</priority>
      </url>';

echo '<url>
        <loc>http://localhost/website_canhan/movies.php</loc>
        <priority>0.8</priority>
      </url>';

$api_url = "http://localhost/website_canhan/api/movies.php?action=list";
$json = file_get_contents($api_url);
$response = json_decode($json, true);
if ($response && $response['status'] === 'success') {
    foreach ($response['data'] as $movie) {
        $url = "http://localhost/website_canhan/movie_detail.php?id=" . intval($movie['movie_id']);
        echo "<url>
                <loc>{$url}</loc>
                <priority>0.6</priority>
              </url>";
    }
}

echo '</urlset>';
