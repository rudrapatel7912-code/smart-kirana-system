<?php
include 'config.php';

$items = mysqli_query($conn,"
SELECT cart.*,products.product_name
FROM cart
JOIN products ON products.id=cart.product_id
");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    padding:10px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

.btn{
    display:inline-block;
    min-width:40px;
    padding:8px 12px;
    margin:2px;
    text-decoration:none;
    border-radius:6px;
    color:white;
    font-weight:bold;
    text-align:center;
}

.plus{
    background:green;
}

.minus{
    background:orange;
}

.delete{
    background:red;
}

.total{
    margin-top:15px;
    font-size:20px;
    font-weight:bold;
}

</style>

</head>
<body>

<h2>🛒 Cart</h2>

<table>

<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($items)){ ?>

<tr>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>₹<?php echo $row['subtotal']; ?></td>

<td>

<a class="btn plus"
href="update_quantity.php?id=<?php echo $row['id']; ?>&type=plus">+</a>

<a class="btn minus"
href="update_quantity.php?id=<?php echo $row['id']; ?>&type=minus">-</a>

<a class="btn delete"
href="remove_item.php?id=<?php echo $row['id']; ?>">
X
</a>

</td>

</tr>

<?php
$total += $row['subtotal'];
}
?>

</table>

<div class="total">
Total: ₹<?php echo $total; ?>
</div>

</body>
</html>