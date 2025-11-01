<?php
include 'db.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $item_name = strtoupper(trim($_POST['item_name']));
    $category = strtoupper(trim($_POST['category']));
    $stock = intval($_POST['stock']);
    $expiry = $_POST['expiry'];

    if ($id > 0) {
        // UPDATE existing product
        $stmt = $conn->prepare("UPDATE products SET item_name=?, category=?, stock=?, expiry=? WHERE id=?");
        $stmt->bind_param("ssisi", $item_name, $category, $stock, $expiry, $id);
        $stmt->execute();
    } else {
        // ADD new product
        $stmt = $conn->prepare("INSERT INTO products (item_name, category, stock, expiry) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $item_name, $category, $stock, $expiry);
        $stmt->execute();
    }

    // Redirect back to staff dashboard
    header("Location: staff_dashboard.php");
    exit();
} else {
    echo "Invalid Request!";
}
?>
