<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

// Only allow doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}

$msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id   = $_POST['patient_id'];
    $prescription = trim($_POST['prescription']);
    $date         = $_POST['date'] ?? date('Y-m-d');

    if ($patient_id && $prescription) {
        $stmt = $conn->prepare("INSERT INTO prescriptions (doctor_id, patient_id, prescription, date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $_SESSION['user_id'], $patient_id, $prescription, $date);

        if ($stmt->execute()) {
            $msg = "Prescription added successfully!";
        } else {
            $msg = "Failed to add prescription. Error: " . $stmt->error;
        }
    } else {
        $msg = "Please select a patient and enter a prescription.";
    }
}

// Fetch patients assigned to this doctor
$doctor_id = $_SESSION['user_id'];
$patients_sql = "SELECT DISTINCT u.id, u.name 
                 FROM users u 
                 JOIN appointments a ON a.patient_id = u.id 
                 WHERE a.doctor_id = ?";
$stmt_patients = $conn->prepare($patients_sql);
$stmt_patients->bind_param("i", $doctor_id);
$stmt_patients->execute();
$patients_result = $stmt_patients->get_result();
?>

<?php include "../includes/header.php"; ?>

<style>
    .add-prescription-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    h1 {
        color: #023e8a;
        text-align: center;
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #333;
    }

    select, textarea, input[type="date"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    button {
        background: #0077b6;
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #023e8a;
    }

    .msg {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        text-align: center;
    }

    .success {
        background: #e6ffee;
        color: #2ecc71;
    }

    .error {
        background: #ffe6e6;
        color: #c0392b;
    }
</style>

<div class="add-prescription-container">
    <h1>📝 Add New Prescription</h1>

    <?php if($msg != ""): ?>
        <div class="msg <?php echo (str_contains($msg, 'successfully')) ? 'success' : 'error'; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <option value="">-- Select Patient --</option>
            <?php while($patient = $patients_result->fetch_assoc()): ?>
                <option value="<?php echo $patient['id']; ?>">
                    <?php echo htmlspecialchars($patient['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="prescription">Prescription Details:</label>
        <textarea name="prescription" rows="5" placeholder="Enter prescription details..." required></textarea>

        <label for="date">Date:</label>
        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>

        <button type="submit">Add Prescription</button>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
