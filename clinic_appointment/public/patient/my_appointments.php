<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_patient();

$user_id = $_SESSION['user_id'];
// Get patient_id
$stmt = $pdo->prepare("SELECT patient_id FROM patients WHERE user_id = ?");
$stmt->execute([$user_id]);
$patient = $stmt->fetch();
$patient_id = $patient['patient_id'];

$stmt = $pdo->prepare("SELECT a.*, d.full_name as doctor_name, d.specialization 
                       FROM appointments a 
                       JOIN doctors d ON a.doctor_id = d.doctor_id 
                       WHERE a.patient_id = ? 
                       ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll();
?>

<h2>My Appointments</h2>
<a href="book_appointment.php" class="button">Book New Appointment</a>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Status</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($appointments) > 0): ?>
            <?php foreach ($appointments as $appt): ?>
            <tr>
                <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                <td><?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></td>
                <td><?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                <td><?php echo htmlspecialchars($appt['specialization']); ?></td>
                <td><span class="status-badge status-<?php echo $appt['status']; ?>"><?php echo htmlspecialchars(ucfirst($appt['status'])); ?></span></td>
                <td><?php echo htmlspecialchars($appt['notes']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No appointments found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../../includes/footer.php'; ?>
