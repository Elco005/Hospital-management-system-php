<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";
if (!isAdmin()) header("Location: ../login.php");
?>

<?php include "../includes/header.php"; ?>

<h1>Manage Appointments</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date & Time</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
<?php
$sql = "SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.status
        FROM appointments a
        JOIN users p ON a.patient_id = p.id
        JOIN users d ON a.doctor_id = d.id";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['patient']}</td>
            <td>{$row['doctor']}</td>
            <td>{$row['appointment_date']}</td>
            <td>{$row['status']}</td>
            <td><a href='edit_appointment.php?id={$row['id']}'>Edit</a></td>
          </tr>";
}
?>
</table>

<?php include "../includes/footer.php"; ?>
