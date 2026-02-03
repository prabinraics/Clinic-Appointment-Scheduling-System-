<?php
require_once '../../includes/header.php';
require_once '../../config/db.php';

require_admin();

$stmt = $pdo->query("SELECT p.*, u.email FROM patients p JOIN users u ON p.user_id = u.user_id");
$patients = $stmt->fetchAll();
?>

<h2>Manage Patients</h2>
<a href="add_patient.php" class="button">Add New Patient</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?php echo $patient['patient_id']; ?></td>
            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
            <td><?php echo htmlspecialchars($patient['email']); ?></td>
            <td><?php echo htmlspecialchars($patient['phone']); ?></td>
            <td><?php echo htmlspecialchars($patient['age']); ?></td>
            <td>
                <a href="edit_patient.php?id=<?php echo $patient['patient_id']; ?>">Edit</a> | 
                <form method="POST" action="delete_patient.php" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                    <?php echo get_csrf_token_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $patient['patient_id']; ?>">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../../includes/footer.php'; ?>
