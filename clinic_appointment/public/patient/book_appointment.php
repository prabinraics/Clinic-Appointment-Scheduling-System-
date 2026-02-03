<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_patient();

$stmt = $pdo->query("SELECT * FROM doctors");
$doctors = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = clean_input($_POST['doctor_id']);
    $date = clean_input($_POST['date']);
    $time = clean_input($_POST['time']);

    if (!validate_csrf_token()) {
        die("CSRF token validation failed.");
    }
    $patient_id = 0;

    // Get patient_id
    $stmt = $pdo->prepare("SELECT patient_id FROM patients WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $pat = $stmt->fetch();
    if ($pat) $patient_id = $pat['patient_id'];

    // Double check availability server side
    
    // 1. Get doctor's schedule
    $stmt = $pdo->prepare("SELECT available_days, working_hours_start, working_hours_end FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch();

    $is_available = true;
    $error = '';

    if (!$doctor) {
        $is_available = false;
        $error = "Invalid doctor selected.";
    }

    if ($is_available && $date < date('Y-m-d')) {
        $is_available = false;
        $error = "Cannot book appointments in the past.";
    }

    if ($is_available) {
        // 2. Check Day
        $timestamp = strtotime($date);
        $day_name = date('D', $timestamp);
        $available_days = explode(',', $doctor['available_days']);
        $available_days = array_map('trim', $available_days);

        if (!in_array($day_name, $available_days)) {
            $is_available = false;
            $error = "Doctor is not available on this day.";
        }
    }

    if ($is_available) {
        // 3. Check Time
        if ($time < $doctor['working_hours_start'] || $time > $doctor['working_hours_end']) {
            $is_available = false;
            $error = "Selected time is outside working hours.";
        }
    }

    if ($is_available) {
        // 4. Check existing appointments
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
        $stmt->execute([$doctor_id, $date, $time]);
        if ($stmt->fetchColumn() > 0) {
            $is_available = false;
            $error = "Selected time is already booked.";
        }
    }

    if (!$is_available) {
        // $error is already set above
    } else {
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'scheduled')");
        if ($stmt->execute([$patient_id, $doctor_id, $date, $time])) {
            set_message("Appointment booked successfully.");
            redirect('patient/my_appointments.php');
        } else {
            $error = "Failed to book appointment.";
        }
    }
}

?>

<h2>Book Appointment</h2>
<?php if (isset($error)) echo '<div class="alert">' . $error . '</div>'; ?>

<form method="POST" action="" style="max-width: 600px;" id="bookingForm">
    <?php echo get_csrf_token_field(); ?>
    <div class="form-group">
        <label>Select Doctor</label>
        <select name="doctor_id" id="doctor_id" required>
            <option value="">-- Select Doctor --</option>
            <?php foreach ($doctors as $doctor): ?>
                <option value="<?php echo $doctor['doctor_id']; ?>"><?php echo htmlspecialchars($doctor['full_name']) . " (" . htmlspecialchars($doctor['specialization']) . ")"; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="schedule-info" style="display:none; margin-bottom: 20px; background: #eef; padding: 10px; border-radius: 4px;">
        <p><strong>Available Days:</strong> <span id="avail-days"></span></p>
        <p><strong>Working Hours:</strong> <span id="work-hours"></span></p>
    </div>
    
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" id="date" min="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="form-group">
        <label>Time</label>
        <input type="time" name="time" id="time" required>
    </div>

    <div class="form-group">
        <button type="button" id="checkBtn">Check Availability</button>
        <span id="availability-status"></span>
    </div>
    
    <button type="submit" id="submitBtn" disabled>Confirm Booking</button>
</form>

<script src="<?php echo BASE_URL; ?>assets/js/ajax.js"></script>
<?php require_once '../../includes/footer.php'; ?>
