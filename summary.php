<?php
session_start();
require "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$productID = $_POST['product'];
$qty = $_POST['qty'];
$cash = $_POST['cash'];

$sql = "SELECT * FROM products WHERE id=$productID";
$res = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($res);

$total = $product['price'] * $qty;
$change = $cash - $total;
?>
<!DOCTYPE html>
<html>
<head><title>Order Summary</title></head>
<body>
<h2>Order Summary</h2>

<p>Product: <b><?php echo $product['name']; ?></b></p>
<p>Price: <b>₱<?php echo $product['price']; ?></b></p>
<p>Quantity: <b><?php echo $qty; ?></b></p>
<p>Total Cost: <b>₱<?php echo $total; ?></b></p>
<p>Cash Given: <b>₱<?php echo $cash; ?></b></p>
<p>Change: <b>₱<?php echo $change; ?></b></p>

<h3>Thanks for the order!</h3>

<br><a href="order.php">Back to Menu</a>
</body>
</html>
