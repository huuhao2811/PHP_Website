<?php
require '../vendor/autoload.php';
require '../config/database.php';
session_start();

$client = new Google\Client();
$client->setClientId('600768863154-e3hhj6i5djc9tbfoo479r6bro6p2higp.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/website_canhan/api/google_callback.php');

if (!isset($_GET['code'])) {
    header('Location: ../signin.php');
    exit;
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    die('Error fetching token');
}

$client->setAccessToken($token['access_token']);

$oauth2 = new Google\Service\Oauth2($client);
$googleUser = $oauth2->userinfo->get();

$email = $googleUser->email;
$name  = $googleUser->name;

$sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
$user = Database::fetch($sql, ['email' => $email]);

if (!$user) {
    $sqlInsert = "INSERT INTO users (email, username, google_id, role_id) VALUES (:email, :name, :google_id, 3)";
    Database::execute($sqlInsert, [
        'email' => $email,
        'name' => $name,
        'google_id' => $googleUser->id
    ]);
    $user = Database::fetch($sql, ['email' => $email]);
}
if ($user && $user['google_id'] !== $googleUser->id) {
    $sqlUpdate = "UPDATE users SET google_id = :google_id WHERE user_id = :user_id";
    Database::execute($sqlUpdate, [
        'google_id' => $googleUser->id,
        'user_id' => $user['user_id']
    ]);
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
