<?php
require 'db_connect.php';

$result = $conn->query("SELECT * FROM payments ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin – Payment History</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="card">
    <h2>Payment History</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="order-item">
            <div>
                <b><?= $row['customer_name'] ?></b><br>
                <?= $row['services'] ?><br>
                <?= $row['payment_method'] ?> | <?= $row['created_at'] ?>
            </div>
            <div>₹<?= $row['total_amount'] ?></div>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
