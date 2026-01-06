<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $patient_id = $_SESSION['user_id'];
    $date = $_POST['appointment_date'];

    $stmt = $conn->prepare(
        "INSERT INTO appointments (doctor_id, patient_id, appointment_date, status)
         VALUES (?, ?, ?, 'pending')"
    );
    $stmt->bind_param("iis", $doctor_id, $patient_id, $date);

    if ($stmt->execute()) {
        $msg = "✅ Appointment booked successfully!";
        $msgType = "success";
    } else {
        $msg = "❌ Failed to book appointment. Please try again.";
        $msgType = "error";
    }
}

// Fetch doctors
$doctors = $conn->query("SELECT id, name FROM users WHERE role='doctor'");
?>

<?php include "../includes/header.php"; ?>

<style>
    .booking-card {
        max-width: 500px;
        margin: 40px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #0077b6;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: #555;
        margin-bottom: 25px;
        font-size: 14px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #333;
    }

    select, input[type="datetime-local"] {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 14px;
        background: #0077b6;
        border: none;
        border-radius: 25px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #023e8a;
    }

    .msg {
        text-align: center;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: bold;
    }

    .success {
        background: #d8f3dc;
        color: #1b4332;
    }

    .error {
        background: #ffe5e5;
        color: #b00020;
    }

    .back-link {
        text-align: center;
        margin-top: 15px;
    }

    .back-link a {
        color: #0077b6;
        text-decoration: none;
        font-size: 14px;
    }
</style>

<div class="booking-card">
    <h1>📅 Book Appointment</h1>
    <p class="subtitle">Schedule a visit with your preferred doctor</p>

    <?php if ($msg): ?>
        <div class="msg <?php echo $msgType; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Select Doctor</label>
        <select name="doctor_id" required>
            <option value="">-- Choose Doctor --</option>
            <?php while ($doc = $doctors->fetch_assoc()): ?>
                <option value="<?php echo $doc['id']; ?>">
                    <?php echo htmlspecialchars($doc['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Appointment Date & Time</label>
        <input type="datetime-local" name="appointment_date" required>

        <button type="submit">Confirm Appointment</button>
    </form>

    <div class="back-link">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>

