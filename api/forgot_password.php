<?php
require '../config/database.php'; 
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

if (!$email) {
    echo json_encode(['message' => 'Email is required']);
    exit;
}

$sql = "SELECT user_id FROM users WHERE email = :email LIMIT 1";
$user = Database::fetch($sql, ['email' => $email]);

if (!$user) {
    echo json_encode(['message' => 'Email not found']);
    exit;
}

$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+24 hour"));

$sqlInsert = "INSERT INTO password_resets (user_id, token, expires_at) 
              VALUES (:user_id, :token, :expires)";
Database::execute($sqlInsert, [
    'user_id' => $user['user_id'],
    'token' => $token,
    'expires' => $expires
]);

$resetLink = "http://localhost/website_canhan/reset_password.php?token=" . $token;

try {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'hao.nguyenhuu2811@hcmut.edu.vn';
    $mail->Password   = 'eoyr fsqi tojy mlty';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('your_email@gmail.com', 'Movie App');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body    = "Click this link to reset your password: <a href='$resetLink'>$resetLink</a>";

    $mail->send();
    echo json_encode(['message' => 'Reset link sent to your email']);
} catch (Exception $e) {
    echo json_encode(['message' => "Mailer Error: {$mail->ErrorInfo}"]);
}
