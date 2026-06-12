<?php

include 'config.php';

$product_id=$_GET['product_id'];

$product=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM products WHERE id='$product_id'"
)
);

$price=$product['price'];

$check=mysqli_query(
$conn,
"SELECT * FROM cart WHERE product_id='$product_id'"
);

if(mysqli_num_rows($check)>0){

    $cart=mysqli_fetch_assoc($check);

    $qty=$cart['quantity']+1;

    $subtotal=$qty*$price;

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

header("Location: cart.php");