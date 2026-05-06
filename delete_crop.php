<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['farmer_id'])) {
    header("Location: farmer_portal.php");
    exit();
}
if (!isset($_GET['crop_id'])) {
    header("Location: farmer_dashboard.php");
    exit();
}

$crop_id = $_GET['crop_id'];
$farmer_id = $_SESSION['farmer_id'];

$delete_query = "DELETE FROM crop WHERE crop_id='$crop_id' AND farmer_id='$farmer_id'";
if (mysqli_query($connect, $delete_query)) {
    header("Location: farmer_dashboard.php");
    exit();
} else {
    echo "Error deleting crop: " . mysqli_error($connect);
}
?>
