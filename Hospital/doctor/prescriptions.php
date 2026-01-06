<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<style>
    .prescriptions-container {
        padding: 30px;
    }

    h1 {
        color: #023e8a;
        margin-bottom: 10px;
    }

    p {
        color: #555;
        margin-bottom: 20px;
    }

    .search-box {
        margin-bottom: 20px;
    }

    input[type="text"] {
        padding: 10px;
        width: 300px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #0077b6;
        color: #fff;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    @media (max-width: 768px) {
        table, tr, th, td {
            display: block;
        }
        th {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }
        tr {
            margin-bottom: 15px;
            border-bottom: 2px solid #ddd;
        }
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
        td:nth-of-type(3):before { content: "Prescription"; }
        td:nth-of-type(4):before { content: "Date"; }
    }

    /* Optional: Add a button for new prescription */
    .btn-new {
        display: inline-block;
        padding: 10px 18px;
        margin-bottom: 15px;
        background: #0077b6;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-new:hover {
        background: #023e8a;
    }
</style>

<div class="prescriptions-container">
    <h1>💊 Prescriptions</h1>
    <p>Here you can view prescriptions for your patients. Use the search to filter by patient name or date.</p>

    <a href="add_prescription.php" class="btn-new">+ Add New Prescription</a>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search by patient name or prescription..." onkeyup="filterTable()">
    </div>

    <table id="prescriptionsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Prescription</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $doctor_id = $_SESSION['user_id'];
        $sql = "SELECT p.id, u.name AS patient, p.prescription, p.date
                FROM prescriptions p
                JOIN users u ON p.patient_id = u.id
                WHERE p.doctor_id = ?
                ORDER BY p.date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($presc = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$presc['id']}</td>
                    <td>".htmlspecialchars($presc['patient'])."</td>
                    <td>".nl2br(htmlspecialchars($presc['prescription']))."</td>
                    <td>".htmlspecialchars($presc['date'])."</td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<script>
function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("prescriptionsTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) { // skip header
        let tdPatient = tr[i].getElementsByTagName("td")[1];
        let tdPrescription = tr[i].getElementsByTagName("td")[2];
        if (tdPatient && tdPrescription) {
            let txtValue = tdPatient.textContent + " " + tdPrescription.textContent;
            tr[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
        }
    }
}
</script>

<?php include "../includes/footer.php"; ?>

