<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $doctor_id = $_POST['id'];
    
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        if ($stmt->execute([$doctor_id])) {
            set_message("Doctor deleted successfully.");
        }
    } catch (PDOException $e) {
        set_message("Error: " . $e->getMessage());
    }
}

redirect('admin/doctors.php');
?>