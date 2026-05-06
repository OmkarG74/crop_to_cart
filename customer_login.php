<?php
session_start();
$connect = mysqli_connect("localhost", "root", "", "crop_to_cart");
if (!$connect) {
    die("Connection Failed: " . mysqli_connect_error());
}
$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $connect->prepare("SELECT * FROM customer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if email exists
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Verify hashed password
    if (password_verify($password, $row['password'])) {
        // Set session variables
        $_SESSION['customer_id'] = $row['customer_id'];
        $_SESSION['customer_name'] = $row['name'];
        $_SESSION['customer_email'] = $row['email'];

        echo "<script>
                alert('Login successful!');
                window.location.href='customer_dashboard.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Invalid password');
                window.location.href='customer_login.html';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('No account found with this email');
            window.location.href='customer_login.html';
          </script>";
    exit;
}

$stmt->close();
$connect->close();
?>
