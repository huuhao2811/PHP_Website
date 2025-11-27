<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

require_once "../config/database.php";

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$role_id = isset($_POST['role_id']) ? intval($_POST['role_id']) : 2;
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;

if (!$user_id || !$username || !$email) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

try {
    $sqlCheck = "SELECT user_id FROM users WHERE email = :email AND user_id != :user_id";
    $existing = Database::fetch($sqlCheck, ['email' => $email, 'user_id' => $user_id]);
    if ($existing) {
        echo json_encode(["status" => "error", "message" => "Email already exists"]);
        exit;
    }

    if ($password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sqlUpdate = "UPDATE users 
                      SET username = :username, email = :email, password_hash = :password, role_id = :role_id, is_active = :is_active 
                      WHERE user_id = :user_id";
        $params = [
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password,
            'role_id' => $role_id,
            'is_active' => $is_active,
            'user_id' => $user_id
        ];
    } else {
        $sqlUpdate = "UPDATE users 
                      SET username = :username, email = :email, role_id = :role_id, is_active = :is_active 
                      WHERE user_id = :user_id";
        $params = [
            'username' => $username,
            'email' => $email,
            'role_id' => $role_id,
            'is_active' => $is_active,
            'user_id' => $user_id
        ];
    }

    $updated = Database::execute($sqlUpdate, $params); // giả sử Database::execute() trả true/false
    if ($updated) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update user"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
