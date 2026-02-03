<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    session_unset();
    session_destroy();
    redirect('login.php');
} else {
    // If someone tries to access logout.php via GET, just redirect them
    redirect('index.php');
}
?>