<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/auth.php";

// Only allow patients
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

// Fetch billing records for the patient
$sql = "SELECT id, amount, status, created_at FROM billing WHERE patient_id=? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<style>
.billing-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h1 {
    color: #023e8a;
    text-align: center;
    margin-bottom: 25px;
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
    min-width: 80px;
}

.status-pending { background: #f39c12; }
.status-paid    { background: #27ae60; }
.status-overdue { background: #e74c3c; }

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
    td:nth-of-type(2):before { content: "Amount"; }
    td:nth-of-type(3):before { content: "Status"; }
    td:nth-of-type(4):before { content: "Date"; }
}
</style>

<div class="billing-container">
    <h1>💳 My Billing</h1>

    <?php if($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>$<?php echo number_format($row['amount'], 2); ?></td>
                <td>
                    <span class="status 
                        <?php echo strtolower($row['status']) === 'pending' ? 'status-pending' : 
                                   (strtolower($row['status']) === 'paid' ? 'status-paid' : 'status-overdue'); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
                <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px;">No billing records found.</p>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>

