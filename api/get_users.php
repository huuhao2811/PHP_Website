<?php
session_start();
header("Content-Type: application/json");
require_once "../config/database.php"; 

if (!isset($_SESSION['user'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    http_response_code(401);
    exit;
}

if ($_SESSION['user']['role_id'] != 1) {
    echo json_encode(["status" => "error", "message" => "Forbidden"]);
    http_response_code(403);
    exit;
}

try {
    $users = Database::fetchAll("
        SELECT u.user_id, u.username, u.email, u.is_active, r.role_name, u.role_id
        FROM users u
        JOIN roles r ON u.role_id = r.role_id
        ORDER BY u.user_id ASC
    ");

    echo json_encode([
        "status" => "success",
        "data" => $users
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

exit;
