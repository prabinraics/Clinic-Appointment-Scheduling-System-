<?php
// Authentication functions

function login_user($username, $password, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $stmt->execute(['username' => $username, 'email' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Password correct
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        return true;
    }
    return false;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_patient() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'patient';
}

function require_login() {
    if (!is_logged_in()) redirect('login.php');
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        set_message("Access denied. Admin only.");
        redirect('index.php');
    }
}

function require_patient() {
    require_login();
    if (!is_patient()) {
        set_message("Access denied. Patients only.");
        redirect('index.php');
    }
}
?>
