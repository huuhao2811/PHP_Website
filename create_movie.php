<?php
$page_css = "css/create_movie.css";
require 'config/database.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $description = $_POST['description'] ?? '';
    $image = $_POST['image'] ?? '';
    $director = $_POST['director'] ?? '';
    $year = intval($_POST['year'] ?? 0);
    $duration_minutes = intval($_POST['duration_minutes'] ?? 0);
    $rating = floatval($_POST['rating'] ?? 0);

    $sql = "INSERT INTO movies (title, slug, description, image, director, year, duration_minutes, rating, created_at, updated_at) 
            VALUES (:title, :slug, :description, :image, :director, :year, :duration_minutes, :rating, NOW(), NOW())";
    Database::execute($sql, [
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'image' => $image,
        'director' => $director,
        'year' => $year,
        'duration_minutes' => $duration_minutes,
        'rating' => $rating
    ]);

    $_SESSION['success'] = "Movie created successfully!";
    header("Location: movies.php");
    exit;
}
include 'header.php';
?>

<main>
    <div class="form-container">
        <h2 class="section-title">Create New Movie</h2>
        <form method="POST" action="create_movie.php">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Slug:</label>
            <input type="text" name="slug" required>

            <label>Description:</label>
            <textarea name="description" required></textarea>

            <label>Image URL:</label>
            <input type="text" name="image">

            <label>Director:</label>
            <input type="text" name="director">

            <label>Year:</label>
            <input type="number" name="year" min="1900" max="<?= date('Y') ?>">

            <label>Duration (minutes):</label>
            <input type="number" name="duration_minutes" min="1">

            <label>Rating:</label>
            <input type="number" name="rating" min="0" max="10" step="0.1">

            <button type="submit">Create Movie</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>