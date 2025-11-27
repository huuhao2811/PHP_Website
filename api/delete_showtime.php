<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    header("Location: index.php");
    exit;
}

$showtime_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($showtime_id <= 0) {
    $_SESSION['error'] = "Invalid showtime ID.";
    header("Location: movies.php"); 
    exit;
}

try {
    Database::execute("START TRANSACTION");

    Database::execute("DELETE FROM branch_showtimes WHERE showtime_id = ?", [$showtime_id]);

    Database::execute("DELETE FROM showtimes WHERE showtime_id = ?", [$showtime_id]);

    Database::execute("COMMIT");

    $_SESSION['success'] = "Showtime deleted successfully.";

} catch (Exception $e) {
    Database::execute("ROLLBACK");
    $_SESSION['error'] = "Failed to delete showtime: " . $e->getMessage();
}

$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "movies.php";
header("Location: " . $redirect);
exit;
?>
