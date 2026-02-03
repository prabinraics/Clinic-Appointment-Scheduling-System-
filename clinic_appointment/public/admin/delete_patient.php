<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $patient_id = $_POST['id'];
    
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    
    // Get user_id to delete user record content as well (cascade)
    $stmt = $pdo->prepare("SELECT user_id FROM patients WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    $patient = $stmt->fetch();

    if ($patient) {
        // Deleting user will cascade delete patient because of ON DELETE CASCADE
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        if ($stmt->execute([$patient['user_id']])) {
            set_message("Patient deleted successfully.");
        } else {
            set_message("Failed to delete patient.");
        }
    }
}

redirect('admin/patients.php');
?>
