<?php
    $connect = mysqli_connect("localhost", "root", "", "crop_to_cart");
  if (!$connect) {
    die(" Connection Failed: " . mysqli_connect_error());
    } 
  else 
    {
    echo "Connection Successful<br>";
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact = $_POST['contact_number'];
    $address = $_POST['address'];
    $sql = "INSERT INTO customer (name, email, password, contact_number, address)
            VALUES ('$name', '$email', '$password', '$contact', '$address')";
    if (mysqli_query($connect, $sql)) {
        echo "<script>alert('Customer Registered Successfully!'); 
              window.location='customer_portal.html';</script>";
    } else {
        echo " Error: " . mysqli_error($connect);
    }
?>
