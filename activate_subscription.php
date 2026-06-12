<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   CHECK EXISTING ACTIVE PLAN
========================= */
$check = mysqli_query($conn, "
    SELECT * FROM subscriptions
    WHERE user_id = '$user_id'
    AND status = 'active'
    AND end_date >= CURDATE()
");

if (mysqli_num_rows($check) > 0) {
    die("You already have an active subscription.");
}

/* =========================
   CREATE SUBSCRIPTION
========================= */
$plan_name = "Monthly";
$amount = 99;
$status = "active";
$start_date = date("Y-m-d");
$end_date = date("Y-m-d", strtotime("+30 days"));

$sql = "
INSERT INTO subscriptions
(user_id, plan_name, amount, status, start_date, end_date)
VALUES (?, ?, ?, ?, ?, ?)
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "isdsss",
    $user_id,
    $plan_name,
    $amount,
    $status,
    $start_date,
    $end_date
);

mysqli_stmt_execute($stmt);

header("Location: dashboard.php?msg=subscription_success");
exit();
?>