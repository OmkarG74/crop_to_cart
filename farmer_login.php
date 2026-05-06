<?php
include 'db_connect.php';
session_start();
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM farmer WHERE email='$email'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['farmer_id'] = $row['farmer_id'];
            $_SESSION['name'] = $row['name'];
            echo "<script>alert('Login successful!'); window.location.href='farmer_dashboard.php';</script>";
        } else {
            echo "<script>alert('Invalid password.'); window.location.href='farmer_portal.php';</script>";
        }
    } else {
        echo "<script>alert('No user found with that email.'); window.location.href='farmer_portal.php';</script>";
    }
?>