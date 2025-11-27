<?php
$page_css = "css/movies.css";
$pageDescription = "Explore all movies in our catalog. Filter by category, sort by title, and view details with showtimes and locations.";
include 'header.php';
?>


<main>
    <section class="movies-section-index">
        <?php
        $currentCategory = 'all';
        if (!empty($_GET['category'])) {
            $currentCategory = $_GET['category'];
        }

        $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $perPage = 4;

        $api_url = "http://localhost/website_canhan/api/movies.php?action=list";
        $json = file_get_contents($api_url);
        $response = json_decode($json, true);

        $allCategories = [];
        $allMovies = [];
        if ($response && $response['status'] === 'success') {
            $allMovies = $response['data'];
            foreach ($allMovies as $movie) {
                if (!empty($movie['categories'])) {
                    $categories = explode(',', $movie['categories']);
                    foreach ($categories as $category) {
                        $allCategories[] = trim($category);
                    }
                }
            }
            $allCategories = array_unique($allCategories);
        }
        ?>

        <nav class="breadcrumb">
            <a href="index.php">Home</a> &gt;
            <a href="movies.php">Movies</a>
            <?php if ($currentCategory !== 'all'): ?>
                &gt; <a> <?php echo htmlspecialchars($currentCategory); ?> </a>
            <?php endif; ?>
        </nav>

        <h2><?php echo $currentCategory === 'all' ? 'All Movies' : htmlspecialchars($currentCategory) . ' Movies'; ?></h2>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 2): ?>
            <div class="manager-actions">
                <a href="create_movie.php" class="btn back-btn">Create Movie</a>
            </div>
        <?php endif; ?>
        <div class="category-filter">
            <form method="GET" action="movies.php">
                <label for="category">Filter by Category:</label>
                <select name="category" id="category" onchange="this.form.submit()">
                    <option value="all" <?php echo $currentCategory === 'all' ? 'selected' : ''; ?>>All</option>
                    <?php foreach ($allCategories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo $currentCategory === $category ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="sort">Sort:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="default">Default</option>
                    <option value="title_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'title_asc') ? 'selected' : ''; ?>>Title A-Z</option>
                    <option value="title_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'title_desc') ? 'selected' : ''; ?>>Title Z-A</option>
                </select>
            </form>
        </div>

        <!-- Movies grid -->
        <div class="movies-grid">
            <?php
            if (!empty($allMovies)) {
                $filteredMovies = [];
                if ($currentCategory !== 'all') {
                    foreach ($allMovies as $movie) {
                        if (!empty($movie['categories'])) {
                            $categories = explode(',', $movie['categories']);
                            if (in_array($currentCategory, $categories)) {
                                $filteredMovies[] = $movie;
                            }
                        }
                    }
                } else {
                    $filteredMovies = $allMovies;
                }

                $totalMovies = count($filteredMovies);
                $totalPages = ceil($totalMovies / $perPage);

                $offset = ($currentPage - 1) * $perPage;
                $sort = $_GET['sort'] ?? 'default';

                if ($sort === 'title_asc') {
                    usort($filteredMovies, fn($a, $b) => strcmp($a['title'], $b['title']));
                } elseif ($sort === 'title_desc') {
                    usort($filteredMovies, fn($a, $b) => strcmp($b['title'], $a['title']));
                }
                $movies = array_slice($filteredMovies, $offset, $perPage);

                if (!empty($movies)) {
                    foreach ($movies as $movie) {
                        $image = !empty($movie['image']) ? $movie['image'] : 'images/batman.webp';
                        echo '<div class="movie-card" data-category="' . htmlspecialchars($movie['title']) . '">';
                        echo '<img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($movie['title']) . '">';
                        echo '<h3>' . htmlspecialchars($movie['title']) . '</h3>';
                        echo '<p>' . htmlspecialchars($movie['description']) . '</p>';
                        echo '<a href="movie_detail.php?id=' . intval($movie['movie_id']) . '" class="btn">View Details</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No movies found in this category.</p>';
                }
            } else {
                echo '<p>No movies found.</p>';
            }
            ?>
        </div>

        <!-- Pagination -->
        <?php if (isset($totalPages) && $totalPages > 1): ?>
            <div class="pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $active = $i === $currentPage ? 'active' : '';
                    echo '<a class="page-btn ' . $active . '" href="?category=' . urlencode($currentCategory) . '&sort=' . urlencode($sort) . '&page=' . $i . '">' . $i . '</a>';
                }
                ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>