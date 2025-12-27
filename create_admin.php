<?php
include "db_connect.php";

$name = "Admin";
$email = "admin@queensmakeover.com";
$phone = "9999999999";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

mysqli_query($conn,
    "INSERT INTO admin (name, email, phone, password, role)
     VALUES ('$name', '$email', '$phone', '$password', '$role')"
);

echo "ADMIN CREATED SUCCESSFULLY";
?>
