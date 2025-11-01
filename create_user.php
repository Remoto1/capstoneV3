<?php
include 'db.php';

if (isset($_POST['username'], $_POST['password'], $_POST['role'], $_POST['email'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $email = trim($_POST['email']);

    // ✅ Check if username or email already exists
    $check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "Username or email already exists!";
        $check->close();
        $conn->close();
        exit;
    }
    $check->close();

    // ✅ Secure password hashing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert user safely
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error creating user: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Missing fields!";
}
?>
