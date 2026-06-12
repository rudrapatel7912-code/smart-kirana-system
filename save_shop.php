<?php

session_start();

include 'config.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];

    $shop_name = trim($_POST['shop_name']);
    $owner_name = trim($_POST['owner_name']);
    $mobile = trim($_POST['mobile']);
    $upi_id = trim($_POST['upi_id']);
    $address = trim($_POST['address']);

    $sql = "
    INSERT INTO shop_details
    (
        user_id,
        shop_name,
        owner_name,
        mobile,
        upi_id,
        address
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssss",
        $user_id,
        $shop_name,
        $owner_name,
        $mobile,
        $upi_id,
        $address
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Error saving shop details.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

?>