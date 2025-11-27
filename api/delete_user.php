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

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (!$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid user ID']);
    exit;
}

$sql = "DELETE FROM users WHERE user_id = :user_id";
$res = Database::execute($sql, ['user_id' => $user_id]);

if ($res) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete user']);
}
