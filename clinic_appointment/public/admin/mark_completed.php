<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $appointment_id = $_POST['id'];
    
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    
    // Update status to completed
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'completed' WHERE appointment_id = ?");
    if ($stmt->execute([$appointment_id])) {
        set_message("Appointment marked as completed.");
    } else {
        set_message("Failed to update appointment status.");
    }
}

redirect('admin/appointments.php');
?>
