<?php
require_once '../config/db.php';

if (isset($_GET['doctor_id'])) {
    $doctor_id = $_GET['doctor_id'];
    
    $stmt = $pdo->prepare("SELECT available_days, TIME_FORMAT(working_hours_start, '%h:%i %p') as working_hours_start, TIME_FORMAT(working_hours_end, '%h:%i %p') as working_hours_end FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($doctor);
}
?>
