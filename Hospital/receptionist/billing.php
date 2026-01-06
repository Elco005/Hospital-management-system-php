<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

$msg = "";

// Add billing record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO billing (patient_id, amount, status, created_at) VALUES (?, ?, 'Pending', NOW())");
    $stmt->bind_param("id", $patient_id, $amount);

    if ($stmt->execute()) {
        $msg = "Billing record created successfully!";
    } else {
        $msg = "Failed to create billing record.";
    }
}

// Fetch patients for dropdown
$patients = $conn->query("SELECT id, name FROM users WHERE role='patient'");
?>

<?php include "../includes/header.php"; ?>

<h1>Billing Management</h1>

<form method="POST">
    <label>Patient:</label>
    <select name="patient_id" required>
        <option value="">--Select Patient--</option>
        <?php while($p = $patients->fetch_assoc()) {
            echo "<option value='{$p['id']}'>{$p['name']}</option>";
        } ?>
    </select><br><br>

    <label>Amount:</label>
    <input type="number" name="amount" required><br><br>

    <button type="submit">Add Billing</button>
</form>

<p><?php echo $msg; ?></p>

<h2>Existing Billing Records</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php
$sql = "SELECT b.id, u.name AS patient, b.amount, b.status, b.created_at
        FROM billing b
        JOIN users u ON b.patient_id = u.id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['patient']}</td>
            <td>{$row['amount']}</td>
            <td>{$row['status']}</td>
            <td>{$row['created_at']}</td>
          </tr>";
}
?>
</table>

<?php include "../includes/footer.php"; ?>
