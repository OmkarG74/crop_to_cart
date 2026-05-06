<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_portal.html");
    exit();
}

$order_item_id = $_GET['id'];

// Get order ID before deleting
$item = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT order_id FROM order_item WHERE order_item_id='$order_item_id'"));
$order_id = $item['order_id'];

// Delete item
mysqli_query($connect,
    "DELETE FROM order_item WHERE order_item_id='$order_item_id'");

// Update total
mysqli_query($connect,
    "UPDATE orders 
     SET total_amount = (SELECT IFNULL(SUM(subtotal),0) FROM order_item WHERE order_id='$order_id')
     WHERE order_id='$order_id'");

// If cart becomes empty → delete the order entirely
$check = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS items FROM order_item WHERE order_id='$order_id'"));

if ($check['items'] == 0) {
    mysqli_query($connect, "DELETE FROM orders WHERE order_id='$order_id'");
}

header("Location: view_cart.php");
exit();
?>
