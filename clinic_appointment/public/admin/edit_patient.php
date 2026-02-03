<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';
require_once '../../includes/validation.php';

require_admin();

if (!isset($_GET['id'])) {
    redirect('admin/patients.php');
}

$patient_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, u.username, u.email FROM patients p JOIN users u ON p.user_id = u.user_id WHERE p.patient_id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

if (!$patient) {
    set_message("Patient not found.");
    redirect('admin/patients.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean_input($_POST['full_name']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $age = clean_input($_POST['age']);
    $history = clean_input($_POST['medical_history']);

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    if (!validate_phone($phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        // Note: Not updating username/email/password here to keep it simple, but could be added.

        $stmt = $pdo->prepare("UPDATE patients SET full_name = ?, phone = ?, address = ?, age = ?, medical_history = ? WHERE patient_id = ?");
        if ($stmt->execute([$full_name, $phone, $address, $age, $history, $patient_id])) {
            set_message("Patient updated successfully.");
            redirect('admin/patients.php');
        } else {
            $error = "Failed to update patient.";
        }
    }
}
?>

<h2>Edit Patient</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;">
    <?php echo get_csrf_token_field(); ?>
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" pattern="[0-9]{10}" maxlength="10" minlength="10" required title="Please enter a 10-digit phone number">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address"><?php echo htmlspecialchars($patient['address']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" value="<?php echo htmlspecialchars($patient['age']); ?>" required min="1" max="120">
    </div>
    <div class="form-group">
        <label>Medical History</label>
        <textarea name="medical_history"><?php echo htmlspecialchars($patient['medical_history']); ?></textarea>
    </div>
    
    <button type="submit">Update Patient</button>
</form>

<?php require_once '../../includes/footer.php'; ?>
