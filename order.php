<?php
session_start();
require "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Canteen</title>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
<h3>Canteen Menu</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Product</th>
        <th>Price (₱)</th>
    </tr>
    <?php
    mysqli_data_seek($products, 0);
    while ($row = mysqli_fetch_assoc($products)): ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td>₱<?php echo number_format($row['price'], 2); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<br><br>

<form method="POST" action="summary.php">

    Product:<br>
    <select name="product" required>
        <option value="">Select Item</option>

        <?php
        mysqli_data_seek($products, 0);
        while ($row = mysqli_fetch_assoc($products)): ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name'] . " - ₱" . $row['price']; ?>
            </option>
        <?php endwhile; ?>

    </select><br><br>

    Quantity:<br>
    <input type="number" name="qty" min="1" required><br><br>

    Cash:<br>
    <input type="number" name="cash" min="1" required><br><br>

    <button type="submit">Submit Order</button>
</form>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
