<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

$query = "SELECT doctor_name, medication, instructions, created_at 
          FROM prescriptions 
          WHERE patient_id = ? 
          ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<style>
    .card {
        background:#fff;
        padding:20px;
        border-radius:12px;
        box-shadow:0 10px 25px rgba(0,0,0,.08);
        margin-bottom:20px;
    }
    h1 { color:#0077b6; }
</style>

<h1>💊 My Prescriptions</h1>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3>Doctor: <?php echo htmlspecialchars($row['doctor_name']); ?></h3>
            <p><strong>Date:</strong> <?php echo date("d M Y", strtotime($row['created_at'])); ?></p>
            <p><strong>Medication:</strong> <?php echo htmlspecialchars($row['medication']); ?></p>
            <p><strong>Instructions:</strong> <?php echo htmlspecialchars($row['instructions']); ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No prescriptions found.</p>
<?php endif; ?>

<a href="dashboard.php">⬅ Back to Dashboard</a>

<?php include "../includes/footer.php"; ?>

