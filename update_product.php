<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Logged-in user
    $userId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $userName = isset($_SESSION['username']) ? $conn->real_escape_string($_SESSION['username']) : 'SYSTEM';

    // Form data
    $id = intval($_POST['id']);
    $itemName = $conn->real_escape_string($_POST['itemName']);
    $category = $conn->real_escape_string($_POST['category']);
    $stock = intval($_POST['stock']);
    $expiry = $conn->real_escape_string($_POST['expiry']);

    // Fetch OLD product data for logs
    $oldRes = $conn->query("SELECT * FROM products WHERE id=$id");
    $oldData = $oldRes ? $oldRes->fetch_assoc() : null;

    // Update product
    $updateSQL = "
        UPDATE products 
        SET item_name='$itemName', category='$category', stock=$stock, expiry='$expiry'
        WHERE id=$id
    ";

    if ($conn->query($updateSQL) === TRUE) {

        // Fetch NEW product data for logs
        $newRes = $conn->query("SELECT * FROM products WHERE id=$id");
        $newData = $newRes ? $newRes->fetch_assoc() : null;

        // Log change
        $oldValue = $conn->real_escape_string(json_encode($oldData, JSON_PRETTY_PRINT));
        $newValue = $conn->real_escape_string(json_encode($newData, JSON_PRETTY_PRINT));

        $logSQL = "
            INSERT INTO product_logs (user_id, user_name, product_id, item_name, old_value, new_value, action, log_time)
            VALUES ($userId, '$userName', $id, '$itemName', '$oldValue', '$newValue', 'UPDATE', NOW())
        ";
        $conn->query($logSQL);

        echo "success";
    } else {
        echo "error: " . $conn->error;
    }
}
$conn->close();
?>
