<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $department = $_POST["department"];
    $joined = $_POST["joined_date"];
    $role = $_POST["role"];

    $check = $conn->prepare("SELECT id FROM employees WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $message = "This email already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO employees (name, email, password, role, department, joined_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $password, $role, $department, $joined);
        $stmt->execute();
        header("Location: employees.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="navbar">
        <span>Add Employee</span>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="form-box">
        <?php if ($message != "") { ?>
            <p class="error"><?= $message ?></p>
        <?php } ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="department" placeholder="Department" required>
            <input type="date" name="joined_date" required>
            <select name="role">
                <option value="employee">Employee</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit">Add Employee</button>
        </form>
    </div>
</body>
</html>