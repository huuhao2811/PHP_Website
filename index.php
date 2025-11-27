<?php
$pageDescription = "Welcome to Movie Catalog – Browse latest movies, showtimes. Find your favorite movies and plan your visits.";
include 'header.php';
require 'config/database.php';
?>
<main>
    <section class="banner">
        <h1>Welcome to Movie Catalog</h1>
        <p>Discover the latest movies and series!</p>
    </section>

    <section class="movies-section-index">
        <h2>Trending Movies</h2>
        <div class="movies-grid-index">
            <?php
            $sql = "SELECT movie_id, title, image, description, director, year, rating 
                    FROM movies 
                    ORDER BY rating DESC 
                    LIMIT 4";
            $movies = Database::fetchAll($sql);

            foreach ($movies as $movie) {
                $image = !empty($movie['image']) ? $movie['image'] : 'default_movie.jpg';
                echo '<div class="movie-card-index">';
                echo '<div class="movie-image">';
                echo '<img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($movie['title']) . '">';
                echo '</div>';
                echo '<h3>' . htmlspecialchars($movie['title']) . '</h3>';
                echo '<p>' . htmlspecialchars($movie['description']) . '</p>';
                echo '<p><strong>Director:</strong> ' . htmlspecialchars($movie['director']) . '</p>';
                echo '<p><strong>Year:</strong> ' . htmlspecialchars($movie['year']) . ' | <strong>Rating:</strong> ' . htmlspecialchars($movie['rating']) . '</p>';
                echo '<a href="movie_detail.php?id=' . $movie['movie_id'] . '" class="btn">View Details</a>';
                echo '</div>';
            }
            ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
