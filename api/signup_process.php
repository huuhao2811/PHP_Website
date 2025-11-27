<?php
header('Content-Type: application/json');
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role_id = isset($_POST['role_id']) ? intval($_POST['role_id']) : 2; // default Client

if (!$username || !$email || !$password || !in_array($role_id, [1,2])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please fill all required fields and select a valid role.'
    ]);
    exit;
}

if($role_id === 1) {
    $is_active = 0;
}
else {
    $is_active = 1;
}
$sqlCheck = "SELECT user_id FROM users WHERE email = :email";
$existing = Database::fetch($sqlCheck, ['email' => $email]);
if ($existing) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Email already registered.'
    ]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sqlInsert = "
    INSERT INTO users (username, email, password_hash, role_id, is_active, created_at, updated_at)
    VALUES (:username, :email, :password_hash, :role_id, :is_active, NOW(), NOW())
";

try {
    $userId = Database::insert($sqlInsert, [
        'username' => $username,
        'email' => $email,
        'password_hash' => $passwordHash,
        'role_id' => $role_id,
        'is_active' => $is_active
    ]);
    

    echo json_encode([
        'status' => 'success',
        'message' => 'User registered successfully.',
        'user_id' => $userId
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Registration failed: ' . $e->getMessage()
    ]);
}
