<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <span>Welcome, <?= $_SESSION["name"] ?> (<?= $_SESSION["role"] ?>)</span>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <?php if ($_SESSION["role"] == "admin") { ?>
            <h2>Admin Panel</h2>
            <a class="menu-btn" href="employees.php">Manage Employees</a>
            <a class="menu-btn" href="admin_leaves.php">All Leave Requests</a>
        <?php } else { ?>
            <h2>Employee Panel</h2>
            <a class="menu-btn" href="apply_leave.php">Apply Leave</a>
            <a class="menu-btn" href="my_leaves.php">My Leaves</a>
        <?php } ?>
    </div>
</body>
</html>