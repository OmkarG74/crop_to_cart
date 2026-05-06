<?php
$connect = mysqli_connect("localhost", "root", "", "crop_to_cart");

if (!$connect) {
    die(" Connection Failed: " . mysqli_connect_error());
} else {
    echo "Connection Successful<br>";
}
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact = $_POST['contact_number'];
    $address = $_POST['address'];
    $farm_location = $_POST['farm_location'];
    $bank_account = $_POST['bank_account_no'];
    $insertq = "INSERT INTO farmer (name, email, password, contact_number, address, farm_location, bank_account_no)
            VALUES ('$name', '$email', '$password', '$contact', '$address', '$farm_location', '$bank_account')";
    if (mysqli_query($connect, $insertq)) {
        echo "<script>alert('Registration successful!'); window.location.href='farmer_portal.html';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($connect) . "'); window.location.href='farmer_register.php';</script>";
    }
?>