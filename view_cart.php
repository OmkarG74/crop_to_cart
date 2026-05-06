<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_portal.html");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Fetch user cart (order with status = 'cart')
$cart = mysqli_query($connect,
    "SELECT * FROM orders WHERE customer_id='$customer_id' AND status='cart' LIMIT 1");

if (mysqli_num_rows($cart) == 0) {
    $order_id = 0;
    $items = [];
} else {
    $order = mysqli_fetch_assoc($cart);
    $order_id = $order['order_id'];

    // Fetch items in cart
    $items = mysqli_query($connect,
        "SELECT oi.order_item_id, oi.quantity, oi.subtotal,
                c.crop_name, c.price
         FROM order_item oi
         JOIN crop c ON oi.crop_id = c.crop_id
         WHERE oi.order_id='$order_id'");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<style>
body {
  font-family: Arial, sans-serif; background: #f5f5f5; margin: 0;
}
header {
  background: #2e8b57; color: white; padding: 15px; text-align: center;
}
table {
  width: 80%; margin: 20px auto; background: white;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
}
th, td {
  padding: 12px; border-bottom: 1px solid #ddd; text-align: center;
}
th { background: #2e8b57; color: white; }
button, .btn {
  background: #2e8b57; color: white; padding: 8px 12px;
  border: none; border-radius: 5px; cursor: pointer;
}
.btn-danger {
  background: #c62828;
}
.btn:hover { background: #246b44; }
.btn-danger:hover { background: #8e0000; }
.total-box {
  width: 80%; margin: 20px auto; background:white; padding:15px;
  border-radius:10px; font-size:18px; font-weight:bold; text-align:right;
}
</style>
</head>
<body>

<header>
    <h2>Your Cart</h2>
    <a href="customer_dashboard.php" class="btn" style="float:right; margin-top:-30px;">Back</a>
</header>

<?php if ($order_id == 0 || mysqli_num_rows($items) == 0) { ?>

<h3 style="text-align:center; margin-top:50px;">🛒 Your cart is empty.</h3>

<?php } else { ?>

<table>
<tr>
    <th>Crop Name</th>
    <th>Price / kg</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Actions</th>
</tr>

<?php 
$total = 0;
while ($row = mysqli_fetch_assoc($items)) { 
    $total += $row['subtotal'];
?>
<tr>
    <td><?php echo $row['crop_name']; ?></td>
    <td>₹<?php echo $row['price']; ?></td>

    <!-- FIXED QUANTITY — NO UPDATE -->
    <td><?php echo $row['quantity']; ?> kg</td>

    <td>₹<?php echo $row['subtotal']; ?></td>

    <!-- Only Remove Option -->
    <td>
        <a href="remove_item.php?id=<?php echo $row['order_item_id']; ?>" class="btn-danger btn">Remove</a>
    </td>
</tr>
<?php } ?>
</table>

<div class="total-box">
    Total Amount: ₹<?php echo $total; ?>
</div>

<div style="text-align:center; margin-bottom:40px;">
    <a href="checkout.php" class="btn" style="font-size:18px;">Proceed to Checkout</a>
</div>

<?php } ?>

</body>
</html>
