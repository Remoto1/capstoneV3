<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM users WHERE id=$id AND role!='admin'"; // prevent deleting admins
    if ($conn->query($sql)) echo "success"; else echo "Error: " . $conn->error;
}
$conn->close();
?>
