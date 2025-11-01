<?php
session_start();
include 'db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add_product') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $expiry = $_POST['expiry'] ?? null;

    if ($name && $category && $quantity >= 0) {
        $stmt = $conn->prepare("INSERT INTO products (item_name, category, quantity, expiry_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $category, $quantity, $expiry);
        $stmt->execute();

        // Log the action
        $log = $conn->prepare("INSERT INTO product_logs (user_name, item_name, action, new_value, log_time)
                               VALUES (?, ?, 'ADD', ?, NOW())");
        $new_value = json_encode(["category"=>$category, "quantity"=>$quantity, "expiry"=>$expiry]);
        $log->bind_param("sss", $_SESSION['username'], $name, $new_value);
        $log->execute();

        echo "success";
    } else {
        echo "invalid";
    }
}

if ($action === 'delete_product') {
    $id = (int)$_POST['id'];
    $res = $conn->query("SELECT * FROM products WHERE id = $id");
    if ($res->num_rows) {
        $product = $res->fetch_assoc();

        // Delete
        $conn->query("DELETE FROM products WHERE id = $id");

        // Log the delete
        $log = $conn->prepare("INSERT INTO product_logs (user_name, item_name, action, old_value, log_time)
                               VALUES (?, ?, 'DELETE', ?, NOW())");
        $old_value = json_encode($product);
        $log->bind_param("sss", $_SESSION['username'], $product['item_name'], $old_value);
        $log->execute();

        echo "success";
    } else echo "notfound";
}
$conn->close();
