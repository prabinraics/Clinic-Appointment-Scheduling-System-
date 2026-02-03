<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
generate_csrf_token();
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="<?php echo PUBLIC_URL; ?>index.php"><?php echo SITE_NAME; ?></a>
            </div>
            <ul class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="<?php echo PUBLIC_URL; ?>admin/dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo PUBLIC_URL; ?>patient/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li>
                        <form method="POST" action="<?php echo PUBLIC_URL; ?>logout.php" style="display:inline;">
                            <?php echo get_csrf_token_field(); ?>
                            <button type="submit" class="link-button" style="color: var(--text-color); font-weight: 500;">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="<?php echo PUBLIC_URL; ?>login.php">Login</a></li>
                    <li><a href="<?php echo PUBLIC_URL; ?>signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="container">
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
            ?>
        </div>
    <?php endif; ?>