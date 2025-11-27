<?php
require_once "../config/database.php";

$fb_app_id = "1411528217248957";
$fb_app_secret = "746246e3ef84aea3a8964242623cdb86";
$redirect_uri = "http://localhost/website_canhan/api/facebook_callback.php";

if (!isset($_GET['code'])) {
    die("Facebook login failed!");
}

$code = $_GET['code'];

// 1. Lấy access token
$token_url = "https://graph.facebook.com/v20.0/oauth/access_token?" . http_build_query([
    "client_id" => $fb_app_id,
    "redirect_uri" => $redirect_uri,
    "client_secret" => $fb_app_secret,
    "code" => $code
]);

$response = file_get_contents($token_url);
$token_data = json_decode($response, true);
$access_token = $token_data['access_token'];

$user_info = file_get_contents("https://graph.facebook.com/me?fields=id,name,email&access_token=" . $access_token);
$user = json_decode($user_info, true);

$facebook_id = $user['id'];
$email = $user['email'] ?? null;
$username = $user['name'];

$existing = Database::query("SELECT * FROM users WHERE email = ?", [$email])->fetch();

if ($existing) {
    if ($existing['facebook_id'] !== $facebook_id) {
        Database::execute(
            "UPDATE users SET facebook_id = ? WHERE user_id = ?",
            [$facebook_id, $existing['user_id']]
        );
    }

    session_start();
    $_SESSION['user'] = [
        'user_id' => $existing['user_id'],
        'username' => $existing['username'],
        'email' => $existing['email'],
        'role_id' => $existing['role_id']
    ];
    header("Location: /website_canhan/");
    exit;
}

Database::execute(
    "INSERT INTO users (username, email, facebook_id, role_id) VALUES (?, ?, ?, 3)",
    [$username, $email, $facebook_id]
);


$newUser = Database::query("SELECT * FROM users WHERE email = ?", [$email])->fetch();
session_start();
$_SESSION['user'] = $newUser;

header("Location: /website_canhan/");
exit;
