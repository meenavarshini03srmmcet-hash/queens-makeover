<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Debit Card Payment</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="box">
    <h2>Debit Card Payment</h2>

    <form action="payment_success.php" method="POST">
        <label>Card Holder Name</label>
        <input type="text" name="card_name" required>

        <label>Card Number</label>
        <input type="text" maxlength="16" required>

        <label>CVV</label>
        <input type="password" maxlength="3" required>

        <button type="submit">Pay Now</button>
    </form>
</div>

</body>
</html>
