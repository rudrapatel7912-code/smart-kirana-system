<?php

include 'config.php';

$barcode = $_GET['barcode'] ?? '';

if(empty($barcode)){
    die("Barcode Missing");
}

$product = mysqli_query(
$conn,
"SELECT * FROM products WHERE barcode='$barcode'"
);

if(mysqli_num_rows($product)==0){
    die("Product Not Found");
}

$row = mysqli_fetch_assoc($product);

$product_id = $row['id'];
$price = $row['price'];

$check = mysqli_query(
$conn,
"SELECT * FROM cart WHERE product_id='$product_id'"
);

if(mysqli_num_rows($check)>0){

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

}else{

    mysqli_query(
    $conn,
    "INSERT INTO cart
    (product_id,quantity,price,subtotal)
    VALUES
    ('$product_id','1','$price','$price')"
    );
}

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    padding:20px;
}

.box{
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

.btn{
    display:block;
    width:100%;
    padding:15px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    margin-top:10px;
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

<div class="box">

<h2>✅ Product Added</h2>

<h3><?php echo $row['product_name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

<a href="scanner.php" class="btn scan">
Continue Scan
</a>

<a href="cart.php" class="btn cart">
Open Cart
</a>

</div>

</body>
</html>