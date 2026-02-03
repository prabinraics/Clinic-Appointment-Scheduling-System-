<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';
require_once '../../includes/validation.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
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
        // Check existing
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Username or Email already exists.";
    } else {
        try {
            $pdo->beginTransaction();
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'patient')");
            $stmt->execute([$username, $email, $password_hash]);
            $user_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO patients (user_id, full_name, phone, address, age, medical_history) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $phone, $address, $age, $history]);

            $pdo->commit();
            set_message("Patient added successfully.");
            redirect('admin/patients.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error adding patient: " . $e->getMessage();
        }
        }
    }
}
?>

<h2>Add New Patient</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;">
    <?php echo get_csrf_token_field(); ?>
    <!-- User Account Info -->
    <h3>Account Info</h3>
    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <!-- Patient Info -->
    <h3>Personal Info</h3>
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" pattern="[0-9]{10}" maxlength="10" minlength="10" required title="Please enter a 10-digit phone number">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address"></textarea>
    </div>
    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" required min="1" max="120">
    </div>
    <div class="form-group">
        <label>Medical History</label>
        <textarea name="medical_history"></textarea>
    </div>
    
    <button type="submit">Add Patient</button>
</form>

<?php require_once '../../includes/footer.php'; ?>
