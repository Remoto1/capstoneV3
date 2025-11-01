<?php
$servername = "localhost";
$username   = "root";   // default XAMPP user
$password   = "";       // default is empty
$dbname     = "inventory_new";  // new database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
