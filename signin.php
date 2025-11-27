<?php
$page_css = "css/signin.css";
include 'header.php';
?>

<main>
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-form">
                <h2>Sign In</h2>

                <?php
                if (isset($_SESSION['error'])) {
                    echo '<p style="color:red; margin-bottom:10px;">' . htmlspecialchars($_SESSION['error']) . '</p>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<p style="color:green; margin-bottom:10px;">' . htmlspecialchars($_SESSION['success']) . '</p>';
                    unset($_SESSION['success']);
                }
                ?>

                <form action="api/signin_process.php" method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" class="btn signin-btn">Sign In</button>
                    <p><a href="#" id="forgot-password-btn">Forgot password?</a></p>
                    <p>Don't have an account? <a href="signup.php" class="switch-link">Sign Up</a></p>
                </form>
                <a href="api/google_login.php" class="btn google-btn">Sign in with Google</a>
                <a href="api/facebook_login.php" class="btn google-btn">Login with Facebook</a>
            </div>
        </div>
    </section>
</main>
<!-- MODAL -->
<div id="forgot-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Reset Password</h3>
        <form id="forgot-form">
            <input type="email" id="forgot-email" placeholder="Enter your email" required>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <p id="forgot-response" style="margin-top:10px;"></p>
    </div>
</div>

<script>
    // Modal select
    const modal = document.getElementById("forgot-modal");
    const btn = document.getElementById("forgot-password-btn");
    const span = document.querySelector(".modal .close");

    btn.onclick = () => modal.style.display = "block";
    span.onclick = () => modal.style.display = "none";
    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = "none";
    }

    // AJAX reset password
    document.getElementById("forgot-form").addEventListener("submit", async function(e) {
        e.preventDefault();
        const email = document.getElementById("forgot-email").value;

        const res = await fetch("api/forgot_password.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                email
            })
        });

        const data = await res.json();
        document.getElementById("forgot-response").innerText = data.message;
    });
</script>

<?php include 'footer.php'; ?>