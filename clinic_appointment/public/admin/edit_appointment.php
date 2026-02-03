<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

if (!isset($_GET['id'])) redirect('admin/appointments.php');

$appointment_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
$stmt->execute([$appointment_id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    set_message("Appointment not found.");
    redirect('admin/appointments.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = clean_input($_POST['date']);
    $time = clean_input($_POST['time']);
    $status = clean_input($_POST['status']);
    $notes = clean_input($_POST['notes']);

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    $stmt = $pdo->prepare("UPDATE appointments SET appointment_date=?, appointment_time=?, status=?, notes=? WHERE appointment_id=?");
    if ($stmt->execute([$date, $time, $status, $notes, $appointment_id])) {
        set_message("Appointment updated successfully.");
        redirect('admin/appointments.php');
    } else {
        $error = "Failed to update appointment.";
    }
}
?>

<h2>Edit Appointment</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;">
    <?php echo get_csrf_token_field(); ?>
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" value="<?php echo $appointment['appointment_date']; ?>" required>
    </div>
    <div class="form-group">
        <label>Time</label>
        <input type="time" name="time" value="<?php echo $appointment['appointment_time']; ?>" required>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="scheduled" <?php if($appointment['status'] == 'scheduled') echo 'selected'; ?>>Scheduled</option>
            <option value="completed" <?php if($appointment['status'] == 'completed') echo 'selected'; ?>>Completed</option>
            <option value="cancelled" <?php if($appointment['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>
    </div>
    <div class="form-group">
        <label>Notes</label>
        <textarea name="notes"><?php echo htmlspecialchars($appointment['notes']); ?></textarea>
    </div>
    
    <button type="submit">Update Appointment</button>
</form>

<?php require_once '../../includes/footer.php'; ?>
