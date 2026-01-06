<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<h1>Manage Patients</h1>

<p>View or modify patient information.</p>

<!-- Example Table -->
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Medical History</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users WHERE role='patient'");
    while($patient = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$patient['id']}</td>
                <td>{$patient['name']}</td>
                <td>{$patient['email']}</td>
                <td>{$patient['medical_history']}</td>
                <td>
                    <a href='edit_patient.php?id={$patient['id']}'>Edit</a> |
                    <a href='delete_patient.php?id={$patient['id']}'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include "../includes/footer.php"; ?>
