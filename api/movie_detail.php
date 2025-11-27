<?php
header('Content-Type: application/json');

// include database
require_once "../config/database.php";

// Lấy movie_id từ query param
$movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($movie_id <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid movie ID.'
    ]);
    exit;
}

// Truy vấn chi tiết phim
$sql = "SELECT * FROM movies WHERE movie_id = :movie_id";
$movie = Database::fetch($sql, ['movie_id' => $movie_id]);

if (!$movie) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Movie not found.'
    ]);
    exit;
}

// Lấy danh sách categories của phim
$sqlCategories = "
    SELECT c.category_id, c.name, c.slug
    FROM movie_categories mc
    JOIN categories c ON mc.category_id = c.category_id
    WHERE mc.movie_id = :movie_id
";
$categories = Database::fetchAll($sqlCategories, ['movie_id' => $movie_id]);

$sqlShowtimes = "
    SELECT s.showtime_id, s.show_date, s.start_time, s.end_time,
           b.branch_id, b.name as branch_name, b.google_map_link,
           bs.total_seats, bs.seats_booked
    FROM showtimes s
    JOIN branch_showtimes bs ON s.showtime_id = bs.showtime_id
    JOIN branches b ON bs.branch_id = b.branch_id
    WHERE s.movie_id = :movie_id
    ORDER BY s.show_date ASC, s.start_time ASC
";
$showtimes = Database::fetchAll($sqlShowtimes, ['movie_id' => $movie_id]);

// Trả về JSON
echo json_encode([
    'status' => 'success',
    'data' => [
        'movie' => $movie,
        'categories' => $categories,
        'showtimes' => $showtimes
    ]
]);

