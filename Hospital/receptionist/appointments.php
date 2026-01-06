<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

$msg = "";

// Book appointment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $patient_id = $_POST['patient_id'];
    $date = $_POST['appointment_date'];

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_id, appointment_date, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("iis", $doctor_id, $patient_id, $date);
    if ($stmt->execute()) {
        $msg = "Appointment scheduled successfully!";
    } else {
        $msg = "Failed to schedule appointment.";
    }
}

// Fetch doctors and patients for dropdowns
$doctors = $conn->query("SELECT id, name FROM users WHERE role='doctor'");
$patients = $conn->query("SELECT id, name FROM users WHERE role='patient'");
?>

<?php include "../includes/header.php"; ?>

<h1>Manage Appointments</h1>

<form method="POST">
    <label>Patient:</label>
    <select name="patient_id" required>
        <option value="">--Select Patient--</option>
        <?php while($p = $patients->fetch_assoc()) {
            echo "<option value='{$p['id']}'>{$p['name']}</option>";
        } ?>
    </select><br><br>

    <label>Doctor:</label>
    <select name="doctor_id" required>
        <option value="">--Select Doctor--</option>
        <?php while($d = $doctors->fetch_assoc()) {
            echo "<option value='{$d['id']}'>{$d['name']}</option>";
        } ?>
    </select><br><br>

    <label>Appointment Date:</label>
    <input type="datetime-local" name="appointment_date" required><br><br>

    <button type="submit">Schedule Appointment</button>
</form>

<p><?php echo $msg; ?></p>

<h2>Existing Appointments</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date & Time</th>
    <th>Status</th>
</tr>

<?php
$sql = "SELECT a.id, u1.name AS patient, u2.name AS doctor, a.appointment_date, a.status
        FROM appointments a
        JOIN users u1 ON a.patient_id = u1.id
        JOIN users u2 ON a.doctor_id = u2.id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['patient']}</td>
            <td>{$row['doctor']}</td>
            <td>{$row['appointment_date']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
?>
</table>

<?php include "../includes/footer.php"; ?>
