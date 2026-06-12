<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$amount = 99;
$upi_id = "8735099237@ibl";

$upi_link = "upi://pay?pa=$upi_id&pn=SmartKirana&am=$amount&cu=INR";

$qr = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upi_link);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Subscription</title>
    <style>
        body{text-align:center;font-family:Arial;background:#f4f4f4;padding:20px;}
        .box{background:white;padding:20px;max-width:400px;margin:auto;border-radius:10px;}
        .btn{display:block;margin-top:15px;padding:12px;background:green;color:#fff;text-decoration:none;border-radius:5px;}
    </style>
</head>
<body>

<div class="box">

<h2>💳 Pay ₹99 Subscription</h2>

<img src="<?php echo $qr; ?>" width="200">

<a class="btn" href="<?php echo $upi_link; ?>">
Pay via UPI App
</a>

<!-- CONFIRM BUTTON -->
<form action="activate_subscription.php" method="POST">

    <button class="btn" style="background:blue;">
        I Have Paid ₹99
    </button>

</form>

</div>

</body>
</html>