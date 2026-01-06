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

// Handle status update (optional)
if (isset($_POST['update_status'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $status = $_POST['status'];

    $stmt_update = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
    $stmt_update->bind_param("sii", $status, $appointment_id, $_SESSION['user_id']);
    if ($stmt_update->execute()) {
        $msg = "Appointment status updated!";
    } else {
        $msg = "Failed to update status.";
    }
}

// Fetch appointments for this doctor
$doctor_id = $_SESSION['user_id'];
$sql = "SELECT a.id, u.name AS patient_name, a.appointment_date, a.status 
        FROM appointments a
        JOIN users u ON a.patient_id = u.id
        WHERE a.doctor_id=?
        ORDER BY a.appointment_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h1 {
    color: #023e8a;
    margin-bottom: 20px;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background-color: #0077b6;
    color: #fff;
}

tr:hover {
    background-color: #f1f1f1;
}

.status {
    padding: 5px 10px;
    border-radius: 6px;
    color: #fff;
    font-weight: bold;
    text-align: center;
    display: inline-block;
    min-width: 90px;
}

.status-Pending { background: #f39c12; }
.status-Completed { background: #27ae60; }
.status-Cancelled { background: #e74c3c; }

select {
    padding: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    padding: 5px 10px;
    border-radius: 6px;
    border: none;
    background: #0077b6;
    color: #fff;
    cursor: pointer;
}
button:hover { background: #023e8a; }

@media (max-width: 768px) {
    table, tr, th, td {
        display: block;
    }
    th { position: absolute; top: -9999px; left: -9999px; }
    tr { margin-bottom: 15px; border-bottom: 2px solid #ddd; }
    td {
        border: none;
        position: relative;
        padding-left: 50%;
        text-align: right;
    }
    td:before {
        position: absolute;
        left: 15px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: bold;
        text-align: left;
    }
    td:nth-of-type(1):before { content: "ID"; }
    td:nth-of-type(2):before { content: "Patient"; }
    td:nth-of-type(3):before { content: "Appointment Date"; }
    td:nth-of-type(4):before { content: "Status"; }
    td:nth-of-type(5):before { content: "Actions"; }
}
</style>

<div class="container">
    <h1>📅 My Appointments</h1>

    <?php if($msg != ""): ?>
        <p style="text-align:center; color:green;"><?php echo $msg; ?></p>
    <?php endif; ?>

    <?php if($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Appointment Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                <td><?php echo date("d M Y, H:i", strtotime($row['appointment_date'])); ?></td>
                <td>
                    <span class="status status-<?php echo $row['status']; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                        <select name="status">
                            <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Completed" <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
                            <option value="Cancelled" <?php if($row['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No appointments found.</p>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>

