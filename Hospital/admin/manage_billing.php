<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";
if (!isAdmin()) header("Location: ../login.php");
?>

<?php include "../includes/header.php"; ?>

<h1>Manage Billing</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
<?php
$sql = "SELECT b.id, u.name AS patient, b.amount, b.status 
        FROM billing b 
        JOIN users u ON b.patient_id = u.id";
$result = $conn->query($sql);
while($bill = $result->fetch_assoc()){
    echo "<tr>
            <td>{$bill['id']}</td>
            <td>{$bill['patient']}</td>
            <td>{$bill['amount']}</td>
            <td>{$bill['status']}</td>
            <td><a href='edit_billing.php?id={$bill['id']}'>Edit</a></td>
          </tr>";
}
?>
</table>

<?php include "../includes/footer.php"; ?>
