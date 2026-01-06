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

<h1>Manage Doctors</h1>

<p>Here you can add, update, or remove doctor records.</p>

<!-- Example Table -->
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Specialization</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users WHERE role='doctor'");
    while($doctor = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$doctor['id']}</td>
                <td>{$doctor['name']}</td>
                <td>{$doctor['email']}</td>
                <td>{$doctor['specialization']}</td>
                <td>
                    <a href='edit_doctor.php?id={$doctor['id']}'>Edit</a> |
                    <a href='delete_doctor.php?id={$doctor['id']}'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include "../includes/footer.php"; ?>
