<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription</title>
    <link rel="stylesheet" href="subscription.css">
</head>

<body>

<div class="card">

    <h1>Smart Kirana Pro</h1>

    <div class="price">₹99 / Month</div>

    <ul>
        <li>✓ Unlimited Billing</li>
        <li>✓ QR Payment</li>
        <li>✓ WhatsApp Share</li>
        <li>✓ Barcode Scanner</li>
        <li>✓ Cart Management</li>
    </ul>

    <!-- SEND TO PAYMENT PAGE -->
    <form action="payment.php" method="POST">

        <button type="submit" class="btn">
            Subscribe Now
        </button>

    </form>

</div>

</body>
</html>