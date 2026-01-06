<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

// Only allow receptionists
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<h1>Receptionist Dashboard</h1>
<p>Welcome! Here you can register patients, manage appointments, and handle billing.</p>

<ul>
    <li><a href="register_patient.php">Register Patient</a></li>
    <li><a href="appointments.php">Manage Appointments</a></li>
    <li><a href="billing.php">Billing</a></li>
</ul>

<?php include "../includes/footer.php"; ?>
