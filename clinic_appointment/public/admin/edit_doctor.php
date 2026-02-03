<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';
require_once '../../includes/validation.php';

require_admin();

if (!isset($_GET['id'])) redirect('admin/doctors.php');

$doctor_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    set_message("Doctor not found.");
    redirect('admin/doctors.php');
}

$current_days = explode(',', $doctor['available_days']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean_input($_POST['full_name']);
    $specialization = clean_input($_POST['specialization']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $available_days = isset($_POST['days']) ? implode(',', $_POST['days']) : '';
    $start_time = clean_input($_POST['start_time']);
    $end_time = clean_input($_POST['end_time']);

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    if (!validate_phone($phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        $stmt = $pdo->prepare("UPDATE doctors SET full_name=?, specialization=?, email=?, phone=?, available_days=?, working_hours_start=?, working_hours_end=? WHERE doctor_id=?");
        if ($stmt->execute([$full_name, $specialization, $email, $phone, $available_days, $start_time, $end_time, $doctor_id])) {
            set_message("Doctor updated successfully.");
            redirect('admin/doctors.php');
        } else {
            $error = "Failed to update doctor.";
        }
    }
}
?>

<h2>Edit Doctor</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;">
    <?php echo get_csrf_token_field(); ?>
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($doctor['full_name']); ?>" required>
    </div>
    <div class="form-group">
        <label>Specialization</label>
        <input type="text" name="specialization" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" required>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($doctor['phone']); ?>" pattern="[0-9]{10}" maxlength="10" minlength="10" required title="Please enter a 10-digit phone number">
    </div>
    
    <div class="form-group">
        <label>Available Days</label>
        <?php 
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        foreach ($days as $day) {
            $checked = in_array($day, $current_days) ? 'checked' : '';
            echo "<label><input type='checkbox' name='days[]' value='$day' $checked> $day</label> ";
        }
        ?>
    </div>

    <div class="form-group">
        <label>Working Hours Start</label>
        <input type="time" name="start_time" value="<?php echo $doctor['working_hours_start']; ?>" required>
    </div>
    <div class="form-group">
        <label>Working Hours End</label>
        <input type="time" name="end_time" value="<?php echo $doctor['working_hours_end']; ?>" required>
    </div>
    
    <button type="submit">Update Doctor</button>
</form>

<?php require_once '../../includes/footer.php'; ?>