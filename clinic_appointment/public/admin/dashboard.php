<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

// Get counts
$patient_count = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$doctor_count = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$appointment_count = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['username']; ?> (Admin)</p>

<div class="dashboard-stats">
    <div class="stat-box">
        <h3>Patients</h3>
        <p><?php echo $patient_count; ?></p>
        <a href="patients.php">Manage Patients</a>
    </div>
    <div class="stat-box">
        <h3>Doctors</h3>
        <p><?php echo $doctor_count; ?></p>
        <a href="doctors.php">Manage Doctors</a>
    </div>
    <div class="stat-box">
        <h3>Appointments</h3>
        <p><?php echo $appointment_count; ?></p>
        <a href="appointments.php">Manage Appointments</a>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>