<?php
$servername = "localhost";
$username = "root";       // Default XAMPP MySQL username
$password = "";           // No password by default in XAMPP
$database = "leave_management";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>
