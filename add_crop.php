<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['farmer_id'])) {
    header("Location: farmer_portal.html");
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

if (isset($_POST['submit'])) {

    $crop_name = mysqli_real_escape_string($connect, $_POST['crop_name']);
    $category = mysqli_real_escape_string($connect, $_POST['category']);
    $quantity = mysqli_real_escape_string($connect, $_POST['quantity']);
    $price = mysqli_real_escape_string($connect, $_POST['price']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    // Insert into crop table
    $query = "INSERT INTO crop (crop_name, category, description, quantity, price, farmer_id)
              VALUES ('$crop_name', '$category', '$description', '$quantity', '$price', '$farmer_id')";

    if (mysqli_query($connect, $query)) {
        echo "<script>
                alert('Crop added successfully!');
                window.location='farmer_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($connect) . "');
                window.location='farmer_dashboard.php';
              </script>";
    }
}
?>
