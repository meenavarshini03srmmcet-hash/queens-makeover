<?php
session_start();
include "db_connect.php";

/* Secure access */
if (
    !isset($_SESSION['payment_done'], $_SESSION['user_email'])
) {
    header("Location: payment_success.php");
    exit;
}

/* Fetch registered user using email */
$email = $_SESSION['user_email'];

$sql = "SELECT id, name, phone FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$user_id = $user['id'];
$name    = $user['name'];
$phone   = $user['phone'];

$payment_method = $_SESSION['payment_method'] ?? 'upi';

/* Store payment in DB */
$insert = $conn->prepare(
    "INSERT INTO payments (user_id, customer_name, phone, payment_method)
     VALUES (?, ?, ?, ?)"
);
$insert->bind_param("isss", $user_id, $name, $phone, $payment_method);
$insert->execute();

/* Clear payment session (VERY IMPORTANT) */
unset($_SESSION['payment_done']);
unset($_SESSION['payment_method']);
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>
<style>
body{
    background:#ffe4e1;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Poppins,sans-serif;
}
.card{
    background:white;
    padding:30px;
    border-radius:20px;
    width:380px;
    text-align:center;
    box-shadow:0 15px 30px rgba(0,0,0,.2);
}
</style>
</head>
<body>

<div class="card">
    <h2>Payment Successful ✅</h2>
    <p><b>Name:</b> <?= htmlspecialchars($name) ?></p>
    <p><b>Phone:</b> <?= htmlspecialchars($phone) ?></p>
    <p><b>Payment Method:</b> <?= htmlspecialchars($payment_method) ?></p>
    <p><b>Date:</b> <?= date("d M Y, h:i A") ?></p>
    <hr>
    <p>Thank you for choosing Queens Makeover ❤️</p>
</div>

</body>
</html>
