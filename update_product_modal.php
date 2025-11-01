<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id']);
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    $expiry = mysqli_real_escape_string($conn, $_POST['expiry']);

    if ($id > 0 && $item_name && $category && $expiry) {
        $query = "UPDATE products 
                  SET item_name = '$item_name', category = '$category', stock = $stock, expiry = '$expiry'
                  WHERE id = $id";

        if ($conn->query($query)) {
            echo "<script>alert('✅ Product updated successfully!'); window.location.href='stock.php';</script>";
        } else {
            echo "<script>alert('❌ Update failed: " . addslashes($conn->error) . "'); window.location.href='stock.php';</script>";
        }
    } else {
        echo "<script>alert('⚠️ Invalid input data!'); window.location.href='stock.php';</script>";
    }
} else {
    header("Location: stock.php");
}
$conn->close();
?>
