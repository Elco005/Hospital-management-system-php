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
    .patients-container {
        padding: 30px;
    }

    h1 {
        color: #023e8a;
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
        td:nth-of-type(2):before { content: "Name"; }
        td:nth-of-type(3):before { content: "Email"; }
        td:nth-of-type(4):before { content: "Medical History"; }
    }
</style>

<div class="patients-container">
    <h1>🧑‍🤝‍🧑 My Patients</h1>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search patients by name or email..." onkeyup="filterTable()">
    </div>

    <table id="patientsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Medical History</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $doctor_id = $_SESSION['user_id'];

        // Fetch unique patients assigned to this doctor
        $sql = "SELECT DISTINCT u.id, u.name, u.email, u.medical_history 
                FROM users u
                JOIN appointments a ON a.patient_id = u.id
                WHERE a.doctor_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($patient = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$patient['id']}</td>
                    <td>".htmlspecialchars($patient['name'])."</td>
                    <td>".htmlspecialchars($patient['email'])."</td>
                    <td>".nl2br(htmlspecialchars($patient['medical_history']))."</td>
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
    let table = document.getElementById("patientsTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) { // skip header
        let tdName = tr[i].getElementsByTagName("td")[1];
        let tdEmail = tr[i].getElementsByTagName("td")[2];
        if (tdName && tdEmail) {
            let txtValue = tdName.textContent + " " + tdEmail.textContent;
            tr[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
        }
    }
}
</script>

<?php include "../includes/footer.php"; ?>
