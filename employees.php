<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["delete_id"];

    if ($id != $_SESSION["user_id"]) {
        $stmt = $conn->prepare("DELETE FROM leave_requests WHERE employee_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

$result = $conn->query("SELECT id, name, email, role, department, joined_date FROM employees ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="navbar">
        <span>Manage Employees</span>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="content">
        <a class="menu-btn" href="add_employee.php">+ Add Employee</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td><?= $row["name"] ?></td>
                <td><?= $row["email"] ?></td>
                <td><?= $row["role"] ?></td>
                <td><?= $row["department"] ?></td>
                <td><?= $row["joined_date"] ?></td>
                <td>
                    <?php if ($row["id"] != $_SESSION["user_id"]) { ?>
                    <form method="POST" onsubmit="return confirm('Delete this employee?')">
                        <input type="hidden" name="delete_id" value="<?= $row["id"] ?>">
                        <button class="danger" type="submit">Delete</button>
                    </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
