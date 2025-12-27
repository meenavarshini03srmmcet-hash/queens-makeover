<?php
session_start();

if (!isset($_POST['payment_method'])) {
    header("Location: payment_success.php");
    exit();
}

$_SESSION['payment_method'] = $_POST['payment_method'];

if ($_POST['payment_method'] === 'upi') {
    header("Location: upi_payment.php");
} else {
    header("Location: card_payment.php");
}
exit();
