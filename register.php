<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$phone    = trim($_POST['phone']);
$password = trim($_POST['password']);

/* Check if email already exists */
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    /* ❌ EMAIL ALREADY REGISTERED */
    $_SESSION['login_error'] = "❌ This email is already registered. Please login.";
    header("Location: login.html");
    exit;
}

/* Hash password */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

/* Insert user */
$stmt = $conn->prepare(
    "INSERT INTO users (name, email, phone, password)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);
$stmt->execute();

/* ✅ REGISTRATION SUCCESS */
$_SESSION['login_error'] = "✅ Registration successful. Please login.";
header("Location: login.html");
exit;
