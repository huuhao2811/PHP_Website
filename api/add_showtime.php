<?php
session_start();
header("Content-Type: application/json");
require_once "../config/database.php";

if (!isset($_SESSION['user'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    http_response_code(401);
    exit;
}

// Chỉ admin / manager (role_id = 1) mới được thêm suất chiếu
if ($_SESSION['user']['role_id'] != 1) {
    echo json_encode(["status" => "error", "message" => "Forbidden"]);
    http_response_code(403);
    exit;
}

// Kiểm tra nhận POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$movie_id  = $_POST['movie_id'] ?? null;
$branch_id = $_POST['branch_id'] ?? null;
$date      = $_POST['date'] ?? null;
$time      = $_POST['time'] ?? null;

if (!$movie_id || !$branch_id || !$date || !$time) {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
    exit;
}

try {
    // Tự tính end_time = start_time + 2 giờ (có thể chỉnh)
    $end_time = date("H:i:s", strtotime($time . " + 2 hours"));

    // ===========================
    // 1) Insert vào bảng showtimes
    // ===========================
    Database::query("
        INSERT INTO showtimes (movie_id, show_date, start_time, end_time)
        VALUES (?, ?, ?, ?)
    ", [$movie_id, $date, $time, $end_time]);

    // Lấy ID vừa insert
    $showtime_id = Database::getConnection()->lastInsertId();

    // ================================
    // 2) Insert vào bảng branch_showtimes
    // ================================
    Database::query("
        INSERT INTO branch_showtimes (branch_id, showtime_id, total_seats, seats_booked)
        VALUES (?, ?, 100, 0)
    ", [$branch_id, $showtime_id]);

    echo json_encode([
        "status" => "success",
        "message" => "Showtime added successfully",
        "showtime_id" => $showtime_id
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

exit;
