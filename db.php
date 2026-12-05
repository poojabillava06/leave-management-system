<?php
$conn = new mysqli("localhost", "root", "", "leave_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>