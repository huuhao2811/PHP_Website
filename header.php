<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Catalog</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? '') ?>">
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?= $page_css ?>">
    <?php endif; ?>
</head>

<body>
<header>
    <div class="container header-container">

        <!-- Logo -->
        <div class="logo">
            <a href="index.php"><img src="images/logo.png" alt="Logo" /></a>
        </div>

        <!-- Navigation -->
        <nav class="navbar">

            <!-- DESKTOP MENU -->
            <ul class="nav-desktop">
                <li><a href="index.php">Home</a></li>
                <li><a href="movies.php">Movies</a></li>
                <li><a href="contact.php">Contact</a></li>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 1): ?>
                    <li><a href="user_management.php">User Management</a></li>
                <?php endif; ?>
            </ul>

            <!-- MOBILE MENU (hidden by default) -->
            <ul class="nav-mobile" id="mobileMenu">
                <li><a href="index.php">Home</a></li>
                <li><a href="movies.php">Movies</a></li>
                <li><a href="contact.php">Contact</a></li>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 1): ?>
                    <li><a href="user_management.php">User Management</a></li>
                <?php endif; ?>

                <hr>

                <?php if (isset($_SESSION['user'])): ?>
                    <li><strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="signin.php">Sign In</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>

        </nav>

        <!-- Search Bar -->
        <div class="search-box">
            <input type="text" id="search-input" placeholder="Search movies...">
            <div class="search-results" id="search-results"></div>
        </div>

        <!-- Desktop Auth Buttons -->
        <div class="auth-buttons">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="welcome-text"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                <a href="logout.php" class="btn signin">Logout</a>
            <?php else: ?>
                <a href="signin.php" class="btn signin">Sign In</a>
                <a href="signup.php" class="btn signup">Sign Up</a>
            <?php endif; ?>
        </div>

        <!-- Hamburger -->
        <div class="hamburger" id="hamburgerBtn">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            /* ---------------- SEARCH ---------------- */
            const searchInput = document.getElementById("search-input");
            const resultsBox = document.getElementById("search-results");

            searchInput.addEventListener("keyup", function () {
                let query = searchInput.value.trim();

                if (query.length === 0) {
                    resultsBox.innerHTML = "";
                    resultsBox.style.display = "none";
                    return;
                }

                let xhr = new XMLHttpRequest();
                xhr.open("GET", "api/search_movies.php?q=" + encodeURIComponent(query), true);

                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                            let data = JSON.parse(xhr.responseText);

                            if (data.status === "success") {
                                let html = "";

                                data.data.forEach(movie => {
                                    html += `
                                        <a href="movie_detail.php?id=${movie.movie_id}" class="search-item">
                                            <div>
                                                <h4>${movie.title}</h4>
                                                <p>${movie.year}</p>
                                            </div>
                                        </a>
                                    `;
                                });

                                resultsBox.innerHTML = html;
                                resultsBox.style.display = "block";
                            }
                        } catch (e) {
                            console.error("JSON parse error:", e);
                        }
                    }
                };

                xhr.send();
            });

            document.addEventListener("click", function (e) {
                if (!document.querySelector(".search-box").contains(e.target)) {
                    resultsBox.style.display = "none";
                }
            });

            /* ---------------- HAMBURGER MENU ---------------- */
            const hamburger = document.getElementById("hamburgerBtn");
            const mobileMenu = document.getElementById("mobileMenu");

            hamburger.addEventListener("click", function () {
                mobileMenu.classList.toggle("show");
            });

        });
    </script>

</header>
