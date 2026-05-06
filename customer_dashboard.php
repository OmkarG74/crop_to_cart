<?php
session_start();
include("db_connect.php"); 

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_portal.html");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'];
$customer_email = $_SESSION['customer_email'];

$sql = "SELECT c.crop_id, c.crop_name, c.category, c.description, 
               c.quantity, c.price, f.name AS farmer_name 
        FROM crop c 
        JOIN farmer f ON c.farmer_id = f.farmer_id";
$result = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Customer Dashboard</title>
<style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f4f4f4;
}
header {
  background-color: #2e8b57;
  color: white;
  padding: 15px;
  text-align: center;
}
.crop-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px;
  padding: 20px;
}
.crop-card {
  background: white;
  border-radius: 10px;
  padding: 15px;
  width: 250px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.buy-btn {
  background-color: #2e8b57;
  color: white;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  margin-top: 10px;
}
.buy-btn:hover {
  background-color: #246b44;
}
.cart-btn {
  background-color: #1e6b3b;
  color: white;
  padding: 8px 12px;
  border-radius: 5px;
  text-decoration: none;
  margin-right: 10px;
}

.cart-btn:hover {
  background-color: #14522a;
}
.logout-btn {
  background-color: #c62828;
  color: white;
  padding: 8px 12px;
  border-radius: 5px;
  text-decoration: none;
}

.logout-btn:hover {
  background-color: #8e0000;
}
</style>
</head>
<body>

<header>
  <h2>Welcome, <?php echo $customer_name; ?>!</h2>
  <div>
    <p>Email: <?php echo $customer_email; ?></p>
    <p>Customer ID: <?php echo $customer_id; ?></p>
    <a href="view_cart.php" class="cart-btn">🛒 View Cart</a>
    <a href="logout.php" class="logout-btn" style="color:white;">Logout</a>
  </div>
</header>

<main>
  <h3 style="text-align:center;">Available Crops</h3>
  <div class="crop-container">
    <?php while($row = mysqli_fetch_array($result)) { ?>
      <div class="crop-card">
        <h4><?php echo $row['crop_name']; ?></h4>
        <p><b>Category:</b> <?php echo $row['category']; ?></p>
        <p><b>Description:</b> <?php echo $row['description']; ?></p>
        <p><b>Available:</b> <?php echo $row['quantity']; ?> kg</p>
        <p><b>Price:</b> ₹<?php echo $row['price']; ?> /kg</p>
        <p><b>Farmer:</b> <?php echo $row['farmer_name']; ?></p>

        <!-- ADD TO CART BUTTON -->
        <form action="add_to_cart.php" method="POST">
          <input type="hidden" name="crop_id" value="<?php echo $row['crop_id']; ?>">
          <label><b>Quantity (kg):</b></label>
          <input type="number" name="quantity" min="1" max="<?php echo $row['quantity']; ?>" required>
          <button type="submit" class="buy-btn">Add to Cart</button>
        </form>

      </div>
    <?php } ?>
  </div>
</main>
</body>
</html>
