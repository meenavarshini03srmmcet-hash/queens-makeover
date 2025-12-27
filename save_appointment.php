<?php
session_start();
require 'db_connect.php'; // database connection

// 1️⃣ Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// 2️⃣ Get logged-in user id
$user_id = $_SESSION['user_id'];

// 3️⃣ Get form values safely
$service = isset($_POST['service']) ? $_POST['service'] : '';
$service_type = isset($_POST['service_type']) ? $_POST['service_type'] : '';
$appointment_date = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '';
$appointment_time = isset($_POST['appointment_time']) ? $_POST['appointment_time'] : '';

// 4️⃣ Validation
if (
    empty($service) ||
    empty($service_type) ||
    empty($appointment_date) ||
    empty($appointment_time)
) {
    echo "<script>alert('All fields are required'); window.history.back();</script>";
    exit();
}

// 5️⃣ Insert appointment into database
$sql = "INSERT INTO appointments 
        (user_id, service_name, service_type, appointment_date, appointment_time, status)
        VALUES (?, ?, ?, ?, ?, 'Pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "issss",
    $user_id,
    $service,
    $service_type,
    $appointment_date,
    $appointment_time
);

if ($stmt->execute()) {
    echo "<script>
        alert('Appointment booked successfully!');
        window.location.href = 'appointment.php';
    </script>";
} else {
    echo "<script>
        alert('Error booking appointment');
        window.history.back();
    </script>";
}

$stmt->close();
$conn->close();
?>
