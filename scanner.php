<?php
include 'config.php';

$barcode = $_GET['barcode'] ?? '';

if ($barcode != '') {

    $product = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE barcode='$barcode'"
    );

    if(mysqli_num_rows($product) > 0){

        $row = mysqli_fetch_assoc($product);

        $product_id = $row['id'];
        $price = $row['price'];

        $check = mysqli_query(
            $conn,
            "SELECT * FROM cart WHERE product_id='$product_id'"
        );

        if(mysqli_num_rows($check) > 0){

            $cart = mysqli_fetch_assoc($check);

            $qty = $cart['quantity'] + 1;
            $subtotal = $qty * $price;

            mysqli_query(
                $conn,
                "UPDATE cart
                SET quantity='$qty',
                    subtotal='$subtotal'
                WHERE product_id='$product_id'"
            );

        } else {

            mysqli_query(
                $conn,
                "INSERT INTO cart
                (product_id,quantity,price,subtotal)
                VALUES
                ('$product_id','1','$price','$price')"
            );
        }

        $message = "✅ ".$row['product_name']." Added Successfully";

    } else {

        $message = "❌ Product Not Found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    padding:15px;
}

.card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    text-align:center;
}

.btn{
    display:block;
    width:100%;
    padding:15px;
    margin-top:10px;
    text-decoration:none;
    color:white;
    border-radius:8px;
    box-sizing:border-box;
}

.scan{
    background:#28a745;
}

.cart{
    background:#007bff;
}

</style>
</head>
<body>

<div class="card">

<h2>Smart Kirana</h2>

<p><?php echo $message ?? 'Ready For Scanning'; ?></p>

<button class="btn scan" onclick="openScanner()">
    📷 Scan Next Product
</button>

<script>
function openScanner() {
    window.location.href =
    "intent://scan/#Intent;package=com.geekslab.qrbarcodescanner.pro;end";
}
</script>

<a href="cart.php" class="btn cart">
🛒 Open Cart
</a>

</div>

</body>
</html>