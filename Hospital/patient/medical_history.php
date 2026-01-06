<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

$query = "
    SELECT 
        mr.created_at AS visit_date,
        u.name AS doctor_name,
        mr.diagnosis,
        mr.notes
    FROM medical_records mr
    JOIN users u ON mr.doctor_id = u.id
    WHERE mr.patient_id = ?
    ORDER BY mr.created_at DESC
";

$stmt = $conn->prepare($query);

if (!$stmt) {
    die("SQL Prepare Failed: " . $conn->error);
}

$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<h1>📁 Medical History</h1>

<?php if ($result->num_rows > 0): ?>
<table border="0" cellpadding="12" cellspacing="0" width="100%">
    <tr style="background:#0077b6;color:#fff;">
        <th>Date</th>
        <th>Doctor</th>
        <th>Diagnosis</th>
        <th>Notes</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo date("d M Y", strtotime($row['visit_date'])); ?></td>
        <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
        <td><?php echo htmlspecialchars($row['diagnosis']); ?></td>
        <td><?php echo htmlspecialchars($row['notes']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
    <p>No medical history records found.</p>
<?php endif; ?>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

<?php include "../includes/footer.php"; ?>



