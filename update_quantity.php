<?php

include 'config.php';

$id=$_GET['id'];
$type=$_GET['type'];

$item=mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM cart WHERE id='$id'")
);

$qty=$item['quantity'];

if($type=="plus"){
    $qty++;
}else{
    $qty--;
}

if($qty<=0){

    mysqli_query(
    $conn,
    "DELETE FROM cart WHERE id='$id'"
    );

}else{

    $subtotal=$qty*$item['price'];

    mysqli_query(
    $conn,
    "UPDATE cart
    SET quantity='$qty',
        subtotal='$subtotal'
    WHERE id='$id'"
    );
}

header("Location: cart.php");