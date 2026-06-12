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

    <title>Smart Kirana Dashboard</title>

    <link rel="stylesheet"
          href="dashboard.css">

</head>

<body>

<div class="container">

    <div class="header">

        <h1>Smart Kirana Dashboard</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </p>

    </div>

    <div class="dashboard-grid">


        </div>

        <div class="card">

            <h3>🏪 Shop Details</h3>

            <p>
                Manage shop information
            </p>

            <a href="shop.php">
                Open
            </a>

        </div>

        <div class="card">

            <h3>📷 Barcode Scanner</h3>

            <p>
                Scan products using mobile camera
            </p>

            <a href="scanner.php">
                Open
            </a>

        </div>

        <div class="card">

            <h3>🛒 Cart</h3>

            <p>
                Add and manage products
            </p>

            <a href="cart.php">
                Open
            </a>

        </div>

        <div class="card">

            <h3>🧾 Generate Bill</h3>

            <p>
                Create customer bills
            </p>

            <a href="bill.php">
                Open
            </a>

        </div>

        <div class="card logout">

            <h3>🚪 Logout</h3>

            <p>
                Sign out securely
            </p>

            <a href="logout.php">
                Logout
            </a>

        </div>

    </div>

</div>

</body>
</html>