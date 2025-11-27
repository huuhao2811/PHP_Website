<?php
require_once "../config/database.php"; // điều chỉnh đường dẫn tới file database.php

// Header trả về JSON
header("Content-Type: application/json");

// Lấy action từ query string
$action = $_GET['action'] ?? 'list';

// Lấy danh sách phim cùng danh mục
if ($action === 'list') {
    try {
        $movies = Database::fetchAll("
            SELECT 
                m.movie_id,
                m.title,
                m.slug,
                m.description,
                m.image,
                m.director,
                m.year,
                m.duration_minutes,
                m.rating,
                m.created_at,
                m.updated_at,
                GROUP_CONCAT(c.name) AS categories
            FROM movies m
            LEFT JOIN movie_categories mc ON m.movie_id = mc.movie_id
            LEFT JOIN categories c ON mc.category_id = c.category_id
            GROUP BY m.movie_id
            ORDER BY m.created_at DESC
        ");
        echo json_encode([
            "status" => "success",
            "data" => $movies
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
    exit;
}

// Lấy chi tiết phim theo id
if ($action === 'show' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $movie = Database::fetch("
            SELECT 
                m.movie_id,
                m.title,
                m.slug,
                m.description,
                m.image,
                m.director,
                m.year,
                m.duration_minutes,
                m.rating,
                m.created_at,
                m.updated_at,
                GROUP_CONCAT(c.name) AS categories
            FROM movies m
            LEFT JOIN movie_categories mc ON m.movie_id = mc.movie_id
            LEFT JOIN categories c ON mc.category_id = c.category_id
            WHERE m.movie_id = ?
            GROUP BY m.movie_id
        ", [$id]);

        if (!$movie) {
            echo json_encode([
                "status" => "error",
                "message" => "Movie not found"
            ]);
            exit;
        }

        echo json_encode([
            "status" => "success",
            "data" => $movie
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
    exit;
}

// Action không hợp lệ
echo json_encode([
    "status" => "error",
    "message" => "Invalid API request"
]);
exit;
