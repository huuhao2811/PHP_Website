<?php
require_once '../config/database.php'; // file chứa class Database
header('Content-Type: application/json');

// Lấy query
$q = $_GET['q'] ?? '';

if (strlen($q) === 0) {
    echo json_encode(["status" => "success", "data" => []]);
    exit;
}

$sql = "
    SELECT movie_id, title, image, year
    FROM movies
    WHERE title LIKE :keyword
    LIMIT 10
";

$data = Database::fetchAll($sql, [
    'keyword' => "%$q%"
]);

echo json_encode([
    "status" => "success",
    "data" => $data
]);
exit;
