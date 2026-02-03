<?php
// App-wide configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Detect protocol and host
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Get the project directory relative to the document root
$script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$public_pos = strpos($script_name, '/public/');

if ($public_pos !== false) {
    // Project root is everything before '/public/'
    $project_root = substr($script_name, 0, $public_pos + 1);
} else {
    // Fallback: if not in public, assume we are in a subfolder or project root
    $project_root = str_replace('\\', '/', dirname($script_name));
    if ($project_root !== '/') {
        $project_root .= '/';
    }
}

define('BASE_URL', $protocol . "://" . $host . $project_root);
define('PUBLIC_URL', BASE_URL . 'public/');
define('SITE_NAME', 'Clinic Appointment System');
?>
