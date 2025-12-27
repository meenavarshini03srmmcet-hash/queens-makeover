<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn,
    "UPDATE appointments SET status='$status' WHERE appointment_id='$id'"
);

header("Location: admin_dashboard.php");
exit();
?>
