<?php 
include 'header.php';
require 'config/database.php';

$token = $_GET['token'] ?? '';

$sql = "SELECT * FROM password_resets WHERE token = :token AND expires_at > NOW() LIMIT 1";
$row = Database::fetch($sql, ['token' => $token]);

if (!$row) {
    die("Invalid or expired token.");
}
?>

<main>
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-form">
                <h2>Reset Password</h2>

                <form action="api/reset_password_process.php" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    <input type="password" name="password" placeholder="New Password" required>
                    <button type="submit" class="btn signin-btn">Reset</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>