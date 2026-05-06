<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_portal.html");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$crop_id = $_POST['crop_id'];
$quantity = $_POST['quantity'];

// Fetch crop price
$crop = mysqli_fetch_assoc(mysqli_query($connect, 
            "SELECT price FROM crop WHERE crop_id='$crop_id' "));
$price = $crop['price'];
$subtotal = $price * $quantity;

// STEP 1: Check if Open Order exists
$order = mysqli_fetch_assoc(mysqli_query($connect,
        "SELECT * FROM orders 
         WHERE customer_id='$customer_id' AND status='cart' LIMIT 1"));

if ($order) {
    // existing open cart
    $order_id = $order['order_id'];
} else {
    // create new cart order
    mysqli_query($connect,
        "INSERT INTO orders (customer_id, total_amount, status)
         VALUES ('$customer_id', '0', 'cart')");
    $order_id = mysqli_insert_id($connect);
}

// STEP 2: Check if item already in cart
$check_item = mysqli_fetch_assoc(mysqli_query($connect,
        "SELECT * FROM order_item 
         WHERE order_id='$order_id' AND crop_id='$crop_id'"));

if ($check_item) {
    // Update quantity
    $new_qty = $check_item['quantity'] + $quantity;
    $new_total = $new_qty * $price;

    mysqli_query($connect,
      "UPDATE order_item SET quantity='$new_qty', subtotal='$new_total'
       WHERE order_item_id='{$check_item['order_item_id']}'");
} else {
    // Insert new cart item
    mysqli_query($connect,
      "INSERT INTO order_item (order_id, crop_id, quantity, subtotal)
       VALUES ('$order_id', '$crop_id', '$quantity', '$subtotal')");
}

// Update order total
mysqli_query($connect,
  "UPDATE orders 
   SET total_amount = (SELECT SUM(subtotal) FROM order_item WHERE order_id='$order_id')
   WHERE order_id='$order_id'");

echo "<script>alert('Item added to cart!'); window.location='customer_dashboard.php';</script>";
?>
