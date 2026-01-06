<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isAdmin()) header("Location: ../login.php");
?>

<?php include "../includes/header.php"; ?>

<h1>Manage Departments</h1>

<p>Create or update hospital departments.</p>

<!-- Example Table -->
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Department Name</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM departments");
    while($dept = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$dept['id']}</td>
                <td>{$dept['name']}</td>
                <td>
                    <a href='edit_department.php?id={$dept['id']}'>Edit</a> |
                    <a href='delete_department.php?id={$dept['id']}'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include "../includes/footer.php"; ?>
