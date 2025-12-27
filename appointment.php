<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION['user_id'];
    $service = $_POST['service'] ?? '';
    $type    = $_POST['service_type'] ?? '';
    $date    = $_POST['appointment_date'] ?? '';
    $time    = $_POST['appointment_time'] ?? '';

    if ($service && $type && $date && $time) {

        $sql = "INSERT INTO appointments 
                (user_id, service_name, service_type, appointment_date, appointment_time)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $user_id, $service, $type, $date, $time);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "✅ Appointment booked successfully!";
            header("Location: appointment.php");
            exit;
        } else {
            $error = "❌ Failed to book appointment.";
        }
    } else {
        $error = "❌ Please fill all fields.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="appointment.css">
</head>
<body>

<div class="page-wrapper">

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="success-message show">
        <?= htmlspecialchars($_SESSION['success_message']); ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="success-message show error">
        <?= htmlspecialchars($error); ?>
    </div>
<?php endif; ?>


    <div class="booking-container">
        <h2>Book Appointment</h2>
        <p class="subtitle">Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?></p>

        <form method="POST">

            <label>Service</label>
            <select name="service" id="service" onchange="updateServiceOptions()" required>
                <option value="">-- Select Service --</option>
                <option value="Bridal Makeup">Bridal Makeup</option>
                <option value="Facial">Facial & Skincare</option>
                <option value="Eye Makeup">Eye Makeup</option>
                <option value="Henna">Henna (Mehndi)</option>
                <option value="Nail Art">Nail Art</option>
                <option value="Pedicure">Pedicure & Manicure</option>
                <option value="Threading">Threading</option>
                <option value="Hair Dressing">Hair Dressing</option>
            </select>

            <label>Service Type</label>
            <select name="service_type" id="service_type" required>
                <option value="">-- Select Service Type --</option>
            </select>

            <label>Appointment Date</label>
            <input type="date" name="appointment_date" id="appointment_date" required>

            <label>Appointment Time</label>
            <select name="appointment_time" id="appointment_time" required>
                <option value="">-- Select Time --</option>
                <option>09:00 AM</option>
                <option>10:00 AM</option>
                <option>11:00 AM</option>
                <option>12:00 PM</option>
                <option>02:00 PM</option>
                <option>03:00 PM</option>
                <option>04:00 PM</option>
                <option>05:00 PM</option>
                <option>06:00 PM</option>
            </select>

            <button type="submit">Book Appointment</button>
        </form>

        <a href="my_appointments.php">View My Appointments</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<!-- ================= JAVASCRIPT ================= -->
<script>
/* 🚫 Disable Sunday */
document.getElementById("appointment_date").addEventListener("change", function () {
    if (new Date(this.value).getDay() === 0) {
        alert("Sunday is a Holiday");
        this.value = "";
    }
});

/* 🔁 Service → Service Type */
function updateServiceOptions() {
    const service = document.getElementById("service").value;
    const serviceType = document.getElementById("service_type");

    serviceType.innerHTML = "<option value=''>-- Select Service Type --</option>";

    const data = {
        "Bridal Makeup": ["HD Bridal Makeup", "Airbrush Bridal Makeup", "Matte Bridal Makeup"],
        "Facial": ["Basic Facial", "Gold Facial", "Diamond Facial", "Detan Facial"],
        "Eye Makeup": ["Basic Eye Makeup", "Smokey Eyes", "Bridal Eye Makeup"],
        "Henna": ["Basic Henna", "Bridal Henna", "Mandala Henna"],
        "Nail Art": ["Basic Nail Art", "Premium Nail Art"],
        "Pedicure": ["Classic Pedicure", "Spa Pedicure", "Classic Manicure", "Spa Manicure"],
        "Threading": ["Eyebrow Threading", "UpperLip Threading"],
        "Hair Dressing": ["Straight Cut", "U CUT", "V CUT", "Layer CUT", "Feather CUT", "Hair Colouring", "Hair Oil Massage"]
    };

    if (data[service]) {
        data[service].forEach(item => {
            let opt = document.createElement("option");
            opt.value = item;
            opt.textContent = item;
            serviceType.appendChild(opt);
        });
    }
}
</script>

</body>
</html>
