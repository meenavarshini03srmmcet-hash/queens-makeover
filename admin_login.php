<?php
session_start();
include "db_connect.php";

$email = trim($_POST['email']);
$password = trim($_POST['password']);

$query = "SELECT * FROM admin WHERE email='$email'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $admin = mysqli_fetch_assoc($result);

    // verify hashed password
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        echo "success";
        exit();
    }
}

echo "invalid";
?>
