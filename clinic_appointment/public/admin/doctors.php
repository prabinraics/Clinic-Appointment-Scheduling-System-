<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

$stmt = $pdo->query("SELECT * FROM doctors");
$doctors = $stmt->fetchAll();
?>

<h2>Manage Doctors</h2>
<a href="add_doctor.php" class="button">Add New Doctor</a>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Specialization</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Available Days</th>
            <th>Working Hours</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($doctors as $doctor): ?>
        <tr>
            <td><?php echo htmlspecialchars($doctor['full_name']); ?></td>
            <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
            <td><?php echo htmlspecialchars($doctor['email']); ?></td>
            <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
            <td><?php echo htmlspecialchars($doctor['available_days']); ?></td>
            <td><?php echo date('h:i A', strtotime($doctor['working_hours_start'])) . ' - ' . date('h:i A', strtotime($doctor['working_hours_end'])); ?></td>
            <td>
                <a href="edit_doctor.php?id=<?php echo $doctor['doctor_id']; ?>">Edit</a> | 
                <form method="POST" action="delete_doctor.php" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                    <?php echo get_csrf_token_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $doctor['doctor_id']; ?>">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../../includes/footer.php'; ?>
