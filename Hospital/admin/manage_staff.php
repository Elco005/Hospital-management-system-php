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

<h1>Manage Staff</h1>

<p>Add, edit, or remove hospital staff (receptionists, nurses, etc.)</p>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users WHERE role='receptionist' OR role='nurse'");
    while($staff = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$staff['id']}</td>
                <td>{$staff['name']}</td>
                <td>{$staff['email']}</td>
                <td>{$staff['role']}</td>
                <td>
                    <a href='edit_staff.php?id={$staff['id']}'>Edit</a> |
                    <a href='delete_staff.php?id={$staff['id']}'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include "../includes/footer.php"; ?>
