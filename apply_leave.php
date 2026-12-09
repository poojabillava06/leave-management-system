<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employee") {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST["leave_type"];
    $start = $_POST["start_date"];
    $end = $_POST["end_date"];
    $reason = $_POST["reason"];

    if ($end < $start) {
        $error = "End date cannot be before start date";
    } else {
        $stmt = $conn->prepare("INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $_SESSION["user_id"], $type, $start, $end, $reason);
        $stmt->execute();
        $success = "Leave request submitted. Status: Pending";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply Leave</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>
    <div class="navbar">
        <span>Apply Leave</span>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="form-box">
        <?php if ($error != "") { ?>
            <p class="error"><?= $error ?></p>
        <?php } ?>
        <?php if ($success != "") { ?>
            <p class="success"><?= $success ?></p>
        <?php } ?>

        <form method="POST">
            <select name="leave_type" required>
                <option value="Casual Leave">Casual Leave</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="Annual Leave">Annual Leave</option>
            </select>
            <input type="date" name="start_date" min="<?= date('Y-m-d') ?>" required>
            <input type="date" name="end_date" min="<?= date('Y-m-d') ?>" required>
            <textarea name="reason" placeholder="Reason for leave" required></textarea>
            <button type="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>