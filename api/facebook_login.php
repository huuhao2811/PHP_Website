<?php
$fb_app_id = "1411528217248957";
$redirect_uri = "http://localhost/website_canhan/api/facebook_callback.php";
$scope = "email";

$login_url = "https://www.facebook.com/v20.0/dialog/oauth?" . http_build_query([
    "client_id" => $fb_app_id,
    "redirect_uri" => $redirect_uri,
    "scope" => $scope,
    "response_type" => "code"
]);

header("Location: $login_url");
exit;
