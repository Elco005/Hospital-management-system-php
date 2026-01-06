<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

// Only allow doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<style>
    .dashboard-container {
        padding: 30px;
    }

    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        color: #023e8a;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #555;
        font-size: 15px;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-align: center;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .dashboard-card .icon {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .dashboard-card h3 {
        margin-bottom: 10px;
        color: #0077b6;
    }

    .dashboard-card p {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
    }

    .dashboard-card a {
        display: inline-block;
        padding: 10px 18px;
        background: #0077b6;
        color: #fff;
        border-radius: 20px;
        text-decoration: none;
        font-size: 14px;
    }

    .dashboard-card a:hover {
        background: #023e8a;
    }
</style>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h1>👨‍⚕️ Doctor Dashboard</h1>
        <p>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['name']); ?>. Manage your patients and clinical activities below.</p>
    </div>

    <div class="card-grid">

        <div class="dashboard-card">
            <div class="icon">🧑‍🤝‍🧑</div>
            <h3>My Patients</h3>
            <p>View and manage patients assigned to you.</p>
            <a href="view_patients.php">View Patients</a>
        </div>

        <div class="dashboard-card">
            <div class="icon">📅</div>
            <h3>Appointments</h3>
            <p>Check upcoming and past appointments.</p>
            <a href="appointments.php">View Appointments</a>
        </div>

        <div class="dashboard-card">
            <div class="icon">💊</div>
            <h3>Prescriptions</h3>
            <p>Create and review patient prescriptions.</p>
            <a href="prescriptions.php">Prescriptions</a>
        </div>

        <div class="dashboard-card">
            <div class="icon">📋</div>
            <h3>Medical Records</h3>
            <p>Update diagnoses and treatment notes.</p>
            <a href="medical_records.php">Medical Records</a>
        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>

