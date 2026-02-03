<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

$sql = "SELECT a.*, p.full_name as patient_name, d.full_name as doctor_name 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.patient_id 
        JOIN doctors d ON a.doctor_id = d.doctor_id 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt = $pdo->query($sql);
$appointments = $stmt->fetchAll();
?>

<h2>Manage Appointments</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $appt): ?>
        <tr>
            <td><?php echo $appt['appointment_id']; ?></td>
            <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($appt['doctor_name']); ?></td>
            <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
            <td><?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></td>
            <td><span class="status-badge status-<?php echo $appt['status']; ?>"><?php echo htmlspecialchars(ucfirst($appt['status'])); ?></span></td>
            <td>
                <a href="edit_appointment.php?id=<?php echo $appt['appointment_id']; ?>">Edit</a> | 
                <form method="POST" action="delete_appointment.php" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                    <?php echo get_csrf_token_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $appt['appointment_id']; ?>">
                    <button type="submit" class="link-button delete">Delete</button>
                </form>
                <?php if ($appt['status'] == 'scheduled'): ?>
                    | <form method="POST" action="mark_completed.php" style="display:inline;" onsubmit="return confirm('Mark this checkup as completed?')">
                        <?php echo get_csrf_token_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $appt['appointment_id']; ?>">
                        <button type="submit" class="link-button complete">Mark Completed</button>
                    </form>
                    | <form method="POST" action="cancel_appointment.php" style="display:inline;" onsubmit="return confirm('Cancel this appointment?')">
                        <?php echo get_csrf_token_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $appt['appointment_id']; ?>">
                        <button type="submit" class="link-button cancel">Cancel</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../../includes/footer.php'; ?>
