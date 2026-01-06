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

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt_del = $conn->prepare("DELETE FROM medical_records WHERE id=? AND doctor_id=?");
    $stmt_del->bind_param("ii", $delete_id, $_SESSION['user_id']);
    if ($stmt_del->execute()) {
        $msg = "Medical record deleted successfully!";
    } else {
        $msg = "Failed to delete record.";
    }
}

?>

<?php include "../includes/header.php"; ?>

<style>
    .container {
        padding: 30px;
    }

    h1 {
        color: #023e8a;
        margin-bottom: 15px;
    }

    .btn-add {
        display: inline-block;
        padding: 10px 20px;
        margin-bottom: 15px;
        background: #0077b6;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-add:hover {
        background: #023e8a;
    }

    .search-box {
        margin-bottom: 15px;
    }

    input[type="text"] {
        padding: 10px;
        width: 300px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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

    .action-btn {
        padding: 5px 10px;
        margin-right: 5px;
        border-radius: 6px;
        text-decoration: none;
        color: #fff;
        font-size: 13px;
    }

    .edit-btn { background: #00b894; }
    .edit-btn:hover { background: #019973; }

    .delete-btn { background: #e63946; }
    .delete-btn:hover { background: #c52838; }

    .msg {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        text-align: center;
    }

    .success { background: #e6ffee; color: #2ecc71; }
    .error { background: #ffe6e6; color: #c0392b; }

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
        td:nth-of-type(3):before { content: "Diagnosis"; }
        td:nth-of-type(4):before { content: "Notes"; }
        td:nth-of-type(5):before { content: "Date"; }
        td:nth-of-type(6):before { content: "Actions"; }
    }
</style>

<div class="container">
    <h1>🩺 Medical Records</h1>

    <?php if($msg != ""): ?>
        <div class="msg <?php echo str_contains($msg, 'successfully') ? 'success' : 'error'; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <a href="add_medical_record.php" class="btn-add">+ Add New Record</a>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search medical records..." onkeyup="filterTable()">
    </div>

    <table id="recordsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Diagnosis</th>
                <th>Notes</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $doctor_id = $_SESSION['user_id'];
        $sql = "SELECT mr.id, u.name AS patient, mr.diagnosis, mr.notes, mr.created_at AS date
                FROM medical_records mr
                JOIN users u ON mr.patient_id = u.id
                WHERE mr.doctor_id = ?
                ORDER BY mr.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($record = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $record['id']; ?></td>
                <td><?php echo htmlspecialchars($record['patient']); ?></td>
                <td><?php echo htmlspecialchars($record['diagnosis']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($record['notes'])); ?></td>
                <td><?php echo htmlspecialchars($record['date']); ?></td>
                <td>
                    <a href="edit_medical_record.php?id=<?php echo $record['id']; ?>" class="action-btn edit-btn">Edit</a>
                    <a href="?delete=<?php echo $record['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("recordsTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) { // skip header
        let tds = tr[i].getElementsByTagName("td");
        let txtValue = "";
        for(let j=1; j<tds.length-1; j++) { // skip ID and Actions
            txtValue += tds[j].textContent + " ";
        }
        tr[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
    }
}
</script>

<?php include "../includes/footer.php"; ?>
