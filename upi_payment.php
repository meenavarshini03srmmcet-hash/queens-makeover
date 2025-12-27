<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>UPI Payment</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="box">
    <h2>Google Pay (UPI)</h2>

    <form action="payment_success.php" method="POST">
        <label>Enter UPI ID</label>
        <input type="text" name="upi_id" placeholder="example@okaxis" required>

        <button type="submit">Pay Now</button>
    </form>
</div>

</body>
</html>
