<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

// Only allow patients
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<style>
    .dashboard-title {
        margin-bottom: 10px;
        color: #0077b6;
    }

    .welcome-text {
        margin-bottom: 30px;
        color: #555;
        font-size: 16px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }

    .card {
        background: #ffffff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        text-align: center;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .card h3 {
        margin-bottom: 10px;
        color: #023e8a;
    }

    .card p {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
    }

    .card a {
        display: inline-block;
        padding: 10px 18px;
        background: #0077b6;
        color: #fff;
        border-radius: 20px;
        text-decoration: none;
        font-size: 14px;
    }

    .card a:hover {
        background: #023e8a;
    }
</style>

<h1 class="dashboard-title">Patient Dashboard</h1>
<p class="welcome-text">
    Welcome, <strong><?php echo $_SESSION['name']; ?></strong> 👋  
    Manage your healthcare services easily from here.
</p>

<div class="dashboard-cards">

    <div class="card">
        <h3>📅 Book Appointment</h3>
        <p>Schedule appointments with doctors at your convenience.</p>
        <a href="book_appointment.php">Book Now</a>
    </div>

    <div class="card">
        <h3>💊 Prescriptions</h3>
        <p>View prescriptions issued by your doctor.</p>
        <a href="view_prescriptions.php">View</a>
    </div>

    <div class="card">
        <h3>📁 Medical History</h3>
        <p>Access your diagnosis, treatment records, and reports.</p>
        <a href="medical_history.php">View Records</a>
    </div>

    <div class="card">
        <h3>💳 Billing</h3>
        <p>View invoices, payments, and billing status.</p>
        <a href="billing.php">View Billing</a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>

