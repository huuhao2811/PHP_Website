<?php
require '../vendor/autoload.php';

session_start();

$client = new Google\Client();
$client->setClientId('600768863154-e3hhj6i5djc9tbfoo479r6bro6p2higp.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/website_canhan/api/google_callback.php');
$client->addScope('email');
$client->addScope('profile');

$auth_url = $client->createAuthUrl();
header('Location: ' . $auth_url);
exit;
