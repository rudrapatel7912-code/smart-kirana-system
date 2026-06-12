<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Shop Details</title>

    <link rel="stylesheet" href="shop.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Shop Details</h1>

        <p>
            Enter your shop information
        </p>

        <form
            action="save_shop.php"
            method="POST"
        >

            <div class="form-group">

                <label>Shop Name</label>

                <input
                    type="text"
                    name="shop_name"
                    placeholder="Enter shop name"
                    required
                >

            </div>

            <div class="form-group">

                <label>Owner Name</label>

                <input
                    type="text"
                    name="owner_name"
                    placeholder="Enter owner name"
                    required
                >

            </div>

            <div class="form-group">

                <label>Mobile Number</label>

                <input
                    type="text"
                    name="mobile"
                    placeholder="Enter mobile number"
                    required
                >

            </div>

            <div class="form-group">

                <label>UPI ID</label>

                <input
                    type="text"
                    name="upi_id"
                    placeholder="example@upi"
                    required
                >

            </div>

            <div class="form-group">

                <label>Address</label>

                <textarea
                    name="address"
                    rows="4"
                    placeholder="Enter shop address"
                    required
                ></textarea>

            </div>

            <div class="btn-group">

                <button
                    type="submit"
                    class="btn"
                >
                    Save Shop Details
                </button>

                
            </div>

        </form>

    </div>

</div>

</body>
</html>