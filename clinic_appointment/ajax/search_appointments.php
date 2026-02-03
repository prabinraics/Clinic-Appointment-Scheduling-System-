<?php
require_once '../config/db.php';
// This assumes admin context or public if secure? Usually admin.
// For simplicity, we'll just output JSON. In real app, check session.

if (isset($_GET['q'])) {
    $q = $_GET['q'];
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE appointment_date LIKE ?");
    $stmt->execute(["%$q%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results);
}
?>
