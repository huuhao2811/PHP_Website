<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    header("Location: index.php");
    exit;
}

$movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;
if ($movie_id <= 0) {
    header("Location: index.php");
    exit;
}

try {
    Database::execute("DELETE FROM branch_showtimes WHERE showtime_id IN (SELECT showtime_id FROM showtimes WHERE movie_id = :movie_id)", [
        'movie_id' => $movie_id
    ]);

    Database::execute("DELETE FROM showtimes WHERE movie_id = :movie_id", [
        'movie_id' => $movie_id
    ]);

    Database::execute("DELETE FROM movies WHERE movie_id = :movie_id", [
        'movie_id' => $movie_id
    ]);
    header("Location: /website_canhan/movies.php");
    exit;
} catch (Exception $e) {
    echo "<p>Error deleting movie: " . htmlspecialchars($e->getMessage()) . "</p>";
}
