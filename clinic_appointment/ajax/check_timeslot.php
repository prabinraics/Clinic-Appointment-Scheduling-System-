<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!validate_csrf_token()) {
        echo 'unavailable';
        exit;
    }

    // Check availability
    
    // 1. Get doctor's schedule
    $stmt = $pdo->prepare("SELECT available_days, working_hours_start, working_hours_end FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch();

    if (!$doctor) {
        echo 'unavailable';
        exit;
    }

    // Check if date is in the past
    if ($date < date('Y-m-d')) {
        echo 'unavailable';
        exit;
    }

    // 2. Check Day
    $timestamp = strtotime($date);
    $day_name = date('D', $timestamp); // Mon, Tue, etc.
    // full day name might be needed depending on DB, but existing code suggested "Mon,Tue" format in comments.
    // Let's verify format. The comment in SQL said "Mon,Tue,Wed". 
    // PHP date('D') returns Mon, Tue... matching expected format.
    
    $available_days = explode(',', $doctor['available_days']);
    // Trim spaces just in case
    $available_days = array_map('trim', $available_days);

    if (!in_array($day_name, $available_days)) {
        echo 'unavailable';
        exit;
    }

    // 3. Check Time
    if ($time < $doctor['working_hours_start'] || $time > $doctor['working_hours_end']) {
        echo 'unavailable';
        exit;
    }

    // 4. Check existing appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
    $stmt->execute([$doctor_id, $date, $time]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo 'unavailable';
    } else {
        echo 'available';
    }
}
?>
