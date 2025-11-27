<?php
session_start();
require_once "../config/database.php";

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request.");
    }
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($email) || empty($password)) {
        throw new Exception("Email and password are required.");
    }
    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $user = Database::fetch($sql, ['email' => $email]);

    if (!$user) {
        throw new Exception("Email not found.");
    }
    if (!password_verify($password, $user['password_hash'])) {
        throw new Exception("Incorrect password.");
    }
    if (!$user['is_active']) {
        throw new Exception("Account is inactive. Contact admin.");
    }
    $_SESSION['user'] = [
        'user_id' => $user['user_id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role_id' => $user['role_id']
    ];
    $_SESSION['success'] = "Login successful!";
    header("Location: /website_canhan/index.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: /website_canhan/signin.php");
    exit;
}
