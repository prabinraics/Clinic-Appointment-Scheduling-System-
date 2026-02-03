<?php 
require_once '../includes/header.php'; 
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/validation.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $full_name = clean_input($_POST['full_name']);
    $phone = clean_input($_POST['phone']);
    $age = clean_input($_POST['age']);

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }

    if (!validate_phone($phone)) {
        $error = "Phone number must be exactly 10 digits.";
    }

    // Basic validation
    // Check if user exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Username or Email already exists.";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert into users
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'patient')");
            $stmt->execute([$username, $email, $password_hash]);
            $user_id = $pdo->lastInsertId();

            // Insert into patients
            $stmt = $pdo->prepare("INSERT INTO patients (user_id, full_name, phone, age) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $phone, $age]);

            $pdo->commit();
            set_message("Registration successful. Please login.");
            redirect('login.php');

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 500px; margin: 0 auto;">
    <h2>Patient Registration</h2>
    <?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>
    
    <form method="POST" action="">
        <?php echo get_csrf_token_field(); ?>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" pattern="[0-9]{10}" maxlength="10" minlength="10" required title="Please enter a 10-digit phone number">
        </div>
        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" required min="1" max="120">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php require_once '../includes/footer.php'; ?>
