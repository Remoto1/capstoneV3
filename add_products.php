<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $expiry = !empty($_POST['expiry']) ? $_POST['expiry'] : NULL;

    if ($item === '' || $category === '') {
        echo "Missing required fields.";
        exit;
    }

    if ($expiry === NULL) {
        $stmt = $conn->prepare("INSERT INTO products (item_name, category, stock, expiry) VALUES (?, ?, ?, NULL)");
        $stmt->bind_param("ssi", $item, $category, $quantity);
    } else {
        $stmt = $conn->prepare("INSERT INTO products (item_name, category, stock, expiry) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $item, $category, $quantity, $expiry);
    }

    if ($stmt->execute()) {
        $product_id = $stmt->insert_id;

        // ✅ Log to product_logs (so it shows up in reports.php)
        $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
        $user_name = isset($_SESSION['username']) ? $conn->real_escape_string($_SESSION['username']) : 'SYSTEM';

        $new_value = json_encode([
            'item_name' => $item,
            'category'  => $category,
            'stock'     => $quantity,
            'expiry'    => $expiry
        ], JSON_PRETTY_PRINT);

        $logSQL = "
            INSERT INTO product_logs (user_id, user_name, product_id, item_name, new_value, action, log_time)
            VALUES ($user_id, '$user_name', $product_id, '$item', '$new_value', 'ADD', NOW())
        ";
        $conn->query($logSQL);

        echo "success";
    } else {
        echo "Add failed: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
