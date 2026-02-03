<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $appointment_id = $_POST['id'];
    
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE appointment_id = ?");
    if ($stmt->execute([$appointment_id])) {
        set_message("Appointment deleted successfully.");
    } else {
        set_message("Failed to delete appointment.");
    }
}

redirect('admin/appointments.php');
?>
