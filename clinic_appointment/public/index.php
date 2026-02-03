<?php require_once '../includes/header.php'; ?>

<div class="hero">
    <h1>Welcome to <?php echo SITE_NAME; ?></h1>
    <p>Your health is our priority. Book appointments with our expert doctors easily.</p>
    
    <?php if (!is_logged_in()): ?>
        <div style="margin-top: 30px;">
            <a href="login.php" class="button">Login</a>
            <a href="signup.php" class="button">Sign Up</a>
        </div>
    <?php else: ?>
        <p>You are logged in.</p>
        <?php if (is_admin()): ?>
            <a href="admin/dashboard.php" class="button">Go to Admin Dashboard</a>
        <?php else: ?>
            <a href="patient/dashboard.php" class="button">Go to Patient Dashboard</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>