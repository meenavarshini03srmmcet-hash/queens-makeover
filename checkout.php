<?php
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Queens Makeover</title>
<link rel="stylesheet" href="checkout.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="checkout-container">

    <h2>Checkout 💳</h2>

   

    <!-- CART DETAILS -->
    <div class="checkout-section">
        <h3>Your Order</h3>
        <div id="checkout-items"></div>
        <h4 id="checkout-total"></h4>
    </div>

    <!-- PAYMENT OPTIONS -->
    <div class="checkout-section">
       <form action="process_payment.php" method="POST">
    <h3>Payment Options</h3>

    <label>
        <input type="radio" name="payment_method" value="upi" required>
        Google Pay (UPI)
    </label><br>

    <label>
        <input type="radio" name="payment_method" value="card">
        Debit Card
    </label>

    <br><br>
    <button type="submit" class="btn">Confirm & Pay</button>
</form>


</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let itemsDiv = document.getElementById("checkout-items");
let total = 0;

if (cart.length === 0) {
    itemsDiv.innerHTML = "<p>Your cart is empty 😢</p>";
} else {
    cart.forEach(item => {
        let itemTotal = item.price * item.qty;
        total += itemTotal;

        itemsDiv.innerHTML += `
            <div class="checkout-item">
                <span>${item.name} × ${item.qty}</span>
                <span>₹${itemTotal}</span>
            </div>
        `;
    });
}

document.getElementById("checkout-total").innerText = "Total Amount: ₹" + total;
</script>

</body>
</html>
