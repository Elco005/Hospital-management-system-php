<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";
if (!isAdmin()) header("Location: ../login.php");
?>

<?php include "../includes/header.php"; ?>

<h1>Reports</h1>
<p>Generate hospital operational reports (patients, appointments, billing, staff activity).</p>

<ul>
    <li><a href="report_patients.php">Patient Report</a></li>
    <li><a href="report_appointments.php">Appointments Report</a></li>
    <li><a href="report_billing.php">Billing Report</a></li>
    <li><a href="report_staff.php">Staff Report</a></li>
</ul>

<?php include "../includes/footer.php"; ?>
