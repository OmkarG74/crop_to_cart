<?php
$connect = mysqli_connect("localhost", "root", "", "crop_to_cart");

if (!$connect) {
    die(" Connection Failed: " . mysqli_connect_error());
}
$farmer_table = "CREATE TABLE IF NOT EXISTS farmer (
    farmer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20),
    address VARCHAR(255),
    farm_location VARCHAR(255),
    bank_account_no VARCHAR(50)
)";
if (mysqli_query($connect, $farmer_table)) {
    
} else {
    echo "<script> alert('Error creating farmer table: " . mysqli_error($connect) . "'); </script>";
}
$customer_table = "CREATE TABLE IF NOT EXISTS customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20),
    address VARCHAR(255)
)";

if (mysqli_query($connect, $customer_table)) {
    
} else {
    echo "<script> alert('Error creating customer table: " . mysqli_error($connect) . "'); </script>";
}

$crop_table = "CREATE TABLE IF NOT EXISTS crop (
    crop_id INT AUTO_INCREMENT,
    crop_name VARCHAR(100),
    category VARCHAR(100),
    description TEXT,
    quantity INT,
    price DECIMAL(10,2),
    farmer_id INT,
    PRIMARY KEY (crop_id),
    CONSTRAINT fk_farmer FOREIGN KEY (farmer_id)
        REFERENCES farmer(farmer_id)
        ON DELETE CASCADE
)";

if (mysqli_query($connect, $crop_table)) {
   
} else {
    echo "<script> alert('Error creating crop table: " . mysqli_error($connect) . "'); </script>";
}

$orders_table = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) DEFAULT 0,
    status VARCHAR(20) DEFAULT 'cart',
    customer_id INT,
    CONSTRAINT fk_customer FOREIGN KEY (customer_id)
        REFERENCES customer(customer_id)
        ON DELETE CASCADE
)";
if (mysqli_query($connect, $orders_table)) {
  
} else {
    echo "<script> alert('Error creating orders table: " . mysqli_error($connect) . "'); </script>";
}
$order_item_table = "CREATE TABLE IF NOT EXISTS order_item (
    order_item_id INT AUTO_INCREMENT,
    order_id INT,
    crop_id INT,
    quantity INT,
    subtotal DECIMAL(10,2),
    PRIMARY KEY (order_item_id),
    CONSTRAINT fk_order FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_crop FOREIGN KEY (crop_id)
        REFERENCES crop(crop_id)
        ON DELETE CASCADE
)";
if (mysqli_query($connect, $order_item_table)) {
  
} else {
    echo "<script> alert('Error creating order_item table: " . mysqli_error($connect) . "'); </script>";
}   
?>
