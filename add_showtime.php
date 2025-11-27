<?php
$page_css = "css/add_showtime.css";
require 'config/database.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    header("Location: index.php");
    exit;
}

$movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;
$duration_minutes = isset($_GET['duration']) ? intval($_GET['duration']) : 120;
if ($movie_id <= 0) {
    echo "<main><p>Invalid movie ID.</p></main>";
    include 'footer.php';
    exit;
}

try {
    $branch_list = Database::fetchAll("SELECT branch_id, name FROM branches ORDER BY branch_id ASC");
} catch (Exception $e) {
    echo "<main><p>Cannot load branch list: " . htmlspecialchars($e->getMessage()) . "</p></main>";
    include 'footer.php';
    exit;
}

$error = null;

function add_showtime_direct($movie_id, $branch_id, $date, $time, $end_time) {
    try {
        $sql = "INSERT INTO showtimes (movie_id, show_date, start_time, end_time) 
                VALUES (:movie_id, :show_date, :start_time, :end_time)";
        Database::execute($sql, [
            'movie_id' => $movie_id,
            'show_date' => $date,
            'start_time' => $time,
            'end_time' => $end_time, 
        ]);

        $showtime_id = Database::getConnection()->lastInsertId();

        $sql2 = "INSERT INTO branch_showtimes (branch_id, showtime_id, total_seats) 
                 VALUES (:branch_id, :showtime_id, 100)";
        Database::execute($sql2, [
            'branch_id' => $branch_id,
            'showtime_id' => $showtime_id,
        ]);

        return ['status' => 'success'];
    } catch (Exception $e) {
        return ['status' => 'error', 'message' => $e->getMessage()];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_id = intval($_POST['branch_id']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $end_time = date('H:i:s', strtotime($time) + $duration_minutes*60);
    $response = add_showtime_direct($movie_id, $branch_id, $date, $time, $end_time);

    if ($response && $response['status'] === 'success') {
        header("Location: movie_detail.php?id=" . $movie_id);
        exit;
    } else {
        $error = $response['message'] ?? "Failed to add showtime.";
    }
}
include 'header.php';
?>

<main>
    <section class="form-container">
        <h2>Add Showtime</h2>

        <?php if (!empty($error)) : ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="branch_id">Branch:</label>
                <select name="branch_id" required>
                    <option value="">-- Select branch --</option>
                    <?php foreach ($branch_list as $b) : ?>
                        <option value="<?= htmlspecialchars($b['branch_id']) ?>">
                            <?= htmlspecialchars($b['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" name="date" required>
            </div>

            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" name="time" required>
            </div>

            <button type="submit" class="btn submit-btn">Add Showtime</button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>
