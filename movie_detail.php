<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}

$page_css = "css/movie_detail.css";
include 'header.php';
?>

<?php
$movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$api_url = "http://localhost/website_canhan/api/movie_detail.php?id=" . $movie_id;
$json = @file_get_contents($api_url);
$response = $json ? json_decode($json, true) : null;

if (!$response || $response['status'] !== 'success') {
    echo "<main><p>Movie not found.</p></main>";
    include 'footer.php';
    exit;
}

$movie = $response['data']['movie'];
$categories = $response['data']['categories'];
$showtimes = $response['data']['showtimes'];
$pageDescription = "Watch '{$movie['title']}' directed by {$movie['director']} ({$movie['year']}). Check showtimes, branches, and book your seats now!";

$image = !empty($movie['image']) ? $movie['image'] : 'images/batman.webp';
?>

<head>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
</head>
<main>
    <section class="movie-detail">
        <div class="movie-image">
            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
        </div>
        <div class="movie-info">
            <h2><?= htmlspecialchars($movie['title']) ?></h2>
            <?php if (!empty($categories)) : ?>
                <p><strong>Category:</strong>
                    <?php
                    $cat_names = array_map(function ($c) {
                        return htmlspecialchars($c['name']);
                    }, $categories);
                    echo implode(', ', $cat_names);
                    ?>
                </p>
            <?php endif; ?>
            <p><strong>Director:</strong> <?= htmlspecialchars($movie['director']) ?></p>
            <p><strong>Year:</strong> <?= htmlspecialchars($movie['year']) ?></p>
            <p><strong>Duration:</strong> <?= htmlspecialchars($movie['duration_minutes']) ?> minutes</p>
            <p><strong>Rating:</strong> <?= htmlspecialchars($movie['rating']) ?>/10</p>
            <p class="description"><?= nl2br(htmlspecialchars($movie['description'])) ?></p>

            <?php if (!empty($showtimes)) : ?>
                <h3>Showtimes</h3>
                <div class="showtimes-grid">
                    <?php foreach ($showtimes as $s) :
                        $remainingSeats = $s['total_seats'] - $s['seats_booked'];
                    ?>
                        <div class="showtime-card">
                            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 2): ?>
                                <a href="api/delete_showtime.php?id=<?= $s['showtime_id'] ?>"
                                    onclick="return confirm('Are you sure you want to delete this showtime?');"
                                    class="delete-showtime">X</a>
                            <?php endif; ?>
                            <p>
                                <strong>Branch:</strong> <?= htmlspecialchars($s['branch_name']) ?>
                            </p>
                            <p><strong>Date:</strong> <?= htmlspecialchars($s['show_date']) ?></p>
                            <p><strong>Time:</strong> <?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?></p>
                            <p><strong>Remaining Seats:</strong> <?= $remainingSeats ?></p>
                            <?php if (!empty($s['google_map_link'])) : ?>
                                <p>
                                    <strong>Location:</strong>
                                    <a href="<?= htmlspecialchars($s['google_map_link']) ?>" target="_blank" class="map-link">
                                        View on Google Maps
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 2): ?>
                <div class="add-showtime">
                    <a class="btn back-btn" href="add_showtime.php?movie_id=<?= $movie_id ?>&duration=<?= $movie['duration_minutes'] ?>">
                        + Add Showtime
                    </a>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 2): ?>
                <div class="delete-movie">
                    <a class="btn delete-btn" href="api/delete_movie.php?movie_id=<?= $movie_id ?>"
                        onclick="return confirm('Are you sure you want to delete this movie?');">
                        Delete Movie
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>