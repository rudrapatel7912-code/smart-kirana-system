<?php
session_start();
include 'config.php';

/* =========================
   1. GET SHOP DETAILS
========================= */
$shop = mysqli_query($conn, "SELECT * FROM shop_details LIMIT 1");
$shopData = mysqli_fetch_assoc($shop);

if (!$shopData) {
    die("⚠ Shop details not found!");
}

/* =========================
   2. CUSTOMER PHONE INPUT
========================= */
$customer_phone = "";

if (isset($_POST['customer_phone'])) {
    $customer_phone = preg_replace('/[^0-9]/', '', $_POST['customer_phone']);
}

/* =========================
   3. GET CART ITEMS
========================= */
$cart = mysqli_query($conn, "
    SELECT 
        c.id,
        c.product_id,
        c.quantity,
        c.price,
        c.subtotal,
        p.product_name
    FROM cart c
    JOIN products p ON p.id = c.product_id
");

/* =========================
   4. CHECK CART EMPTY
========================= */
if (mysqli_num_rows($cart) == 0) {
    die("Cart is empty!");
}

/* =========================
   5. CALCULATE TOTAL
========================= */
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bill System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            padding:10px;
            text-align:center;
        }

        .box{
            background:white;
            padding:15px;
            max-width:600px;
            margin:auto;
            border-radius:10px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th,td{
            border:1px solid #ddd;
            padding:8px;
            text-align:center;
        }

        .btn{
            display:inline-block;
            margin-top:10px;
            padding:10px;
            background:green;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        input{
            padding:10px;
            width:80%;
            margin:10px 0;
        }
    </style>
</head>

<body>

<div class="box">

<h2><?php echo $shopData['shop_name']; ?></h2>
<p><?php echo $shopData['address']; ?></p>
<p><?php echo $shopData['mobile']; ?></p>

<table>
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($cart)) { 

    $name = $row['product_name'];
    $qty = $row['quantity'];
    $price = $row['price'];

    $subtotal = $qty * $price;
    $total += $subtotal;
?>

<tr>
    <td><?php echo $name; ?></td>
    <td><?php echo $qty; ?></td>
    <td>₹<?php echo $price; ?></td>
    <td>₹<?php echo $subtotal; ?></td>
</tr>

<?php } ?>

<tr>
    <td colspan="3"><b>Grand Total</b></td>
    <td><b>₹<?php echo $total; ?></b></td>
</tr>
</table>

<br>

<?php
/* =========================
   6. UPI QR CODE
========================= */
$upi = $shopData['upi_id'];

$upi_link = "upi://pay?pa=$upi&pn=" . urlencode($shopData['shop_name']) . "&am=$total&cu=INR";

$qr = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($upi_link);
?>

<h3>Scan & Pay</h3>
<img src="<?php echo $qr; ?>" width="220">

<br><br>

<!-- =========================
     CUSTOMER PHONE FORM
========================= -->
<form method="POST">

    <h3>Customer WhatsApp Number</h3>

    <input type="text" name="customer_phone" placeholder="Enter customer number (e.g. 91XXXXXXXXXX)" required>

    <br>

    <button type="submit" class="btn">
        Generate WhatsApp Bill
    </button>
</form>

<br>

<?php
/* =========================
   7. WHATSAPP MESSAGE
========================= */

$msg = "🧾 *Bill from " . $shopData['shop_name'] . "*\n\n";
$msg .= "📍 " . $shopData['address'] . "\n\n";
$msg .= "💰 Total: ₹$total\n";
$msg .= "💳 UPI: $upi\n\n";
$msg .= "📲 Scan to pay:\n$qr\n\n";
$msg .= "🙏 Thank you!";

if (!empty($customer_phone)) {

    $wa = "https://wa.me/" . $customer_phone . "?text=" . urlencode($msg);

    echo '<a class="btn" href="'.$wa.'" target="_blank">📲 Send WhatsApp Bill</a>';

}
?>

</div>

</body>
</html>