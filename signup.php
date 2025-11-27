<?php include 'header.php'; ?>
<main>
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-form">
                <h2>Sign Up</h2>
                <form id="signupForm">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <select name="role_id" required>
                        <option value="">Select Role</option>
                        <option value="2">Client</option>
                        <option value="1">Manager</option>
                    </select>

                    <button type="submit" class="btn signup-btn">Sign Up</button>
                </form>
                <p id="signupMessage" style="margin-top: 10px; color: #f00;"></p>
                <p>Already have an account? <a href="signin.php" class="switch-link">Sign In</a></p>
            </div>
        </div>
    </section>
</main>

<script>
// AJAX call to signup API
document.getElementById('signupForm').addEventListener('submit', function(e) {
    e.preventDefault(); // prevent normal form submission

    const formData = new FormData(this);
    const messageEl = document.getElementById('signupMessage');

    fetch('api/signup_process.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            messageEl.style.color = '#0f0';
            messageEl.textContent = data.message;
            setTimeout(() => {
                window.location.href = 'signin.php';
            }, 2000);
        } else {
            messageEl.style.color = '#f00';
            messageEl.textContent = data.message;
        }
    })
    .catch(err => {
        messageEl.style.color = '#f00';
        messageEl.textContent = 'An error occurred.';
        console.error(err);
    });
});
</script>
