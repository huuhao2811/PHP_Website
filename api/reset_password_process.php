<?php
require '../config/database.php';
session_start();

$token = $_POST['token'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "SELECT * FROM password_resets WHERE token = :token AND expires_at > NOW() LIMIT 1";
$row = Database::fetch($sql, ['token' => $token]);

if (!$row) {
    $_SESSION['error'] = "Invalid or expired token.";
    header("Location: ../signin.php");
    exit;
}

// Update password

$sqlUpdate = "UPDATE users SET password_hash = :password WHERE user_id = :id";
Database::execute($sqlUpdate, [
    'password' => $password,
    'id' => $row['user_id']
]);

// Delete token
Database::execute("DELETE FROM password_resets WHERE token = :token", ['token' => $token]);

$_SESSION['success'] = "Password reset successfully!";
header("Location: ../signin.php");
exit;
