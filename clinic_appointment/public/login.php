<?php 
require_once '../includes/header.php'; 
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (is_logged_in()) {
    if (is_admin()) redirect('admin/dashboard.php');
    else redirect('patient/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    if (login_user($username, $password, $pdo)) {
        if (is_admin()) redirect('admin/dashboard.php');
        else redirect('patient/dashboard.php');
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<div style="max-width: 400px; margin: 0 auto;">
    <h2>Login</h2>
    <?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>
    
    <form method="POST" action="">
        <?php echo get_csrf_token_field(); ?>
        <div class="form-group">
            <label>Username or Email</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="signup.php">Register here</a></p>
</div>

<?php require_once '../includes/footer.php'; ?>