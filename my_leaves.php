<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employee") {
    header("Location: login.php");
    exit;
}

$id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT leave_type, start_date, end_date, reason, status, applied_on, DATEDIFF(end_date, start_date) + 1 AS days FROM leave_requests WHERE employee_id = ? ORDER BY applied_on DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$counts = ["Pending" => 0, "Approved" => 0, "Rejected" => 0];
$rows = [];

while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
    $counts[$row["status"]]++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Leaves</title>
    <link rel="stylesheet" href="style4.css">
</head>
<body>
    <div class="navbar">
        <span>My Leaves</span>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="content">
        <div class="summary">
            <div>Pending<br><b><?= $counts["Pending"] ?></b></div>
            <div>Approved<br><b><?= $counts["Approved"] ?></b></div>
            <div>Rejected<br><b><?= $counts["Rejected"] ?></b></div>
        </div>

        <?php if (count($rows) == 0) { ?>
            <p>No leave requests yet.</p>
        <?php } else { ?>
        <table>
            <tr>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Applied On</th>
            </tr>
            <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?= $row["leave_type"] ?></td>
                <td><?= $row["start_date"] ?></td>
                <td><?= $row["end_date"] ?></td>
                <td><?= $row["days"] ?></td>
                <td><?= $row["reason"] ?></td>
                <td><span class="badge <?= $row["status"] ?>"><?= $row["status"] ?></span></td>
                <td><?= $row["applied_on"] ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </div>
</body>
</html>