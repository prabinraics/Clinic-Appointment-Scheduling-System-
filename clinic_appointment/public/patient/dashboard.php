<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_patient();

$user_id = $_SESSION['user_id'];
// Get patient details
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$user_id]);
$patient = $stmt->fetch();

if (!$patient) {
    echo "Patient record not found.";
    exit;
}
?>

<h2>Patient Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($patient['full_name']); ?></p>

<div class="dashboard-stats" style="display: flex; gap: 20px; margin-top: 20px;">
    <div class="stat-box" style="background: #fff; padding: 20px; border: 1px solid #ddd; flex: 1;">
        <h3>Book Appointment</h3>
        <p>Schedule a new visit with our doctors.</p>
        <a href="book_appointment.php" class="button">Book Now</a>
    </div>
    <div class="stat-box" style="background: #fff; padding: 20px; border: 1px solid #ddd; flex: 1;">
        <h3>My Appointments</h3>
        <p>View your upcoming and past appointments.</p>
        <a href="my_appointments.php" class="button">View History</a>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
