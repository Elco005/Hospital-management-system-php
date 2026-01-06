<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php"; // contains isAdmin() function

// Only allow admin
if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<h1>Admin Dashboard</h1>
<p>Welcome, Admin! Here you can manage doctors, patients, staff, appointments, billing, and reports.</p>

<div>
    <ul>
        <li><a href="manage_doctors.php">Manage Doctors</a></li>
        <li><a href="manage_patients.php">Manage Patients</a></li>
        <li><a href="manage_staff.php">Manage Staff</a></li>
        <li><a href="manage_departments.php">Manage Departments</a></li>
        <li><a href="manage_appointments.php">Manage Appointments</a></li>
        <li><a href="manage_billing.php">Manage Billing</a></li>
        <li><a href="reports.php">Reports</a></li>
    </ul>
</div>

<?php include "../includes/footer.php"; ?>
