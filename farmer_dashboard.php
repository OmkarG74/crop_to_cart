<?php
session_start();
include("db_connect.php");
if (!isset($_SESSION['farmer_id'])) {
    header("Location: farmer_portal.html");
    exit;
}
$farmer_id = $_SESSION['farmer_id'];
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $address = mysqli_real_escape_string($connect, $_POST['address']);
    $bank_account_no = mysqli_real_escape_string($connect, $_POST['bank_account_no']);
    $update_query = "update farmer 
                     set name='$name', address='$address', bank_account_no='$bank_account_no' 
                     where farmer_id='$farmer_id'";

    if (mysqli_query($connect, $update_query)) {
        echo "<script>alert(' Profile Updated Successfully!');</script>";
    } else {
        echo "<script>alert(' Error: " . mysqli_error($connect) . "');</script>";
    }
}
$query = "select * from farmer where farmer_id = '$farmer_id'";
$result = mysqli_query($connect, $query);
$farmer = mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Farmer Dashboard | Crop2Cart</title>
  <style>
    body { font-family: Arial; margin: 0; background: #f4f6f9; }
    header { background-color: #228B22; color: white; padding: 15px; }
    header h2 { margin: 0; display: inline-block; }
    .logout-btn { float: right; background: white; color: #228B22; padding: 6px 10px; border-radius: 5px; text-decoration: none; }
    .logout-btn:hover { background: #1e6b1e; color: white; }

    .container { margin: 20px; }

    .update-form, .add-crop-form { background: white; padding: 20px; border-radius: 10px; width: 45%; display: inline-block; vertical-align: top; margin-right: 20px; }
    .update-form h3, .add-crop-form h3 { color: #228B22; }

    label { font-weight: bold; }
    input, select, textarea {
      width: 95%; padding: 8px; margin: 6px 0 12px 0;
      border: 1px solid #ccc; border-radius: 4px;
    }

    button, input[type=submit] {
      background-color: #2e8b57; color: white;
      border: none; padding: 10px 20px;
      border-radius: 5px; cursor: pointer;
    }

    button:hover, input[type=submit]:hover {
      background-color: #256c46;
    }

    table { background: white; width: 50%; border-collapse: collapse; vertical-align: top; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: #2e8b57; color: white; }
  </style>
</head>
<body>

<header>
  <h2>Farmer Dashboard</h2>
  <a href="logout.php" class="logout-btn">Logout</a>
</header>

<div class="container">

  <!-- Update Profile Form -->
  <div class="update-form">
    <h3>Update Profile</h3>
    <form method="POST" action="">
      <label>Name:</label>
      <input type="text" name="name" value="<?php echo $farmer['name']; ?>" required>

      <label>Address:</label>
      <input type="text" name="address" value="<?php echo $farmer['address']; ?>" required>

      <label>Bank Account No:</label>
      <input type="text" name="bank_account_no" value="<?php echo $farmer['bank_account_no']; ?>" required>

      <input type="submit" name="update" value="Update Profile">
    </form>
  </div>

  <!-- Add Crop Form -->
  <div class="add-crop-form">
    <h3>Add New Crop</h3>
    <form action="add_crop.php" method="POST" enctype="multipart/form-data">
      <label>Crop Name:</label>
      <input type="text" name="crop_name" required>

      <label>Category:</label>
      <select name="category">
        <option value="Cereal">Cereal</option>
        <option value="Vegetable">Vegetable</option>
        <option value="Fruit">Fruit</option>
        <option value="Pulse">Pulse</option>
      </select>

      <label>Quantity (kg):</label>
      <input type="number" name="quantity" min="1" required>

      <label>Price per kg (₹):</label>
      <input type="number" name="price" min="1" step="0.5" required>

      <label>Description:</label>
      <textarea name="description" rows="3" required></textarea>

      <input type="submit" name="submit" value="Add Crop">
    </form>
  </div>

  <!-- Crop Table -->
  <table>
    <tr>
      <th>Name</th>
      <th>Category</th>
      <th>Qty (kg)</th>
      <th>Price (₹)</th>
      <th>Description</th>
      <th>Delete</th>
    </tr>
    <?php
    $crops = mysqli_query($connect, "SELECT * FROM crop WHERE farmer_id='$farmer_id'");
    if (mysqli_num_rows($crops) > 0) {
      while ($row = mysqli_fetch_array($crops)) {
        echo "<tr>
                <td>{$row['crop_name']}</td>
                <td>{$row['category']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['price']}</td>
                <td>{$row['description']}</td>
                <td><a href='delete_crop.php?crop_id={$row['crop_id']}' onclick=\"return confirm('Are you sure you want to delete this crop?');\">Delete </a></td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='6'>No crops added yet.</td></tr>";
    }
    ?>
  </table>

</div>

</body>
</html>
