<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';
require_once '../../includes/validation.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean_input($_POST['full_name']);
    $specialization = clean_input($_POST['specialization']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    
    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    if (!validate_phone($phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        // Handle days checkbox array
    $available_days = isset($_POST['days']) ? implode(',', $_POST['days']) : '';
    
    $start_time = clean_input($_POST['start_time']);
    $end_time = clean_input($_POST['end_time']);

    $stmt = $pdo->prepare("INSERT INTO doctors (full_name, specialization, email, phone, available_days, working_hours_start, working_hours_end) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$full_name, $specialization, $email, $phone, $available_days, $start_time, $end_time])) {
        set_message("Doctor added successfully.");
        redirect('admin/doctors.php');
    } else {
        $error = "Failed to add doctor.";
    }
    }
}
?>

<h2>Add New Doctor</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;">
    <?php echo get_csrf_token_field(); ?>
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
    </div>
    <div class="form-group">
        <label>Specialization</label>
        <input type="text" name="specialization" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" pattern="[0-9]{10}" maxlength="10" minlength="10" required title="Please enter a 10-digit phone number">
    </div>
    
    <div class="form-group">
        <label>Available Days</label>
        <label><input type="checkbox" name="days[]" value="Mon"> Mon</label>
        <label><input type="checkbox" name="days[]" value="Tue"> Tue</label>
        <label><input type="checkbox" name="days[]" value="Wed"> Wed</label>
        <label><input type="checkbox" name="days[]" value="Thu"> Thu</label>
        <label><input type="checkbox" name="days[]" value="Fri"> Fri</label>
        <label><input type="checkbox" name="days[]" value="Sat"> Sat</label>
        <label><input type="checkbox" name="days[]" value="Sun"> Sun</label>
    </div>

    <div class="form-group">
        <label>Working Hours Start</label>
        <input type="time" name="start_time" required>
    </div>
    <div class="form-group">
        <label>Working Hours End</label>
        <input type="time" name="end_time" required>
    </div>
    
    <button type="submit">Add Doctor</button>
</form>

<?php require_once '../../includes/footer.php'; ?>