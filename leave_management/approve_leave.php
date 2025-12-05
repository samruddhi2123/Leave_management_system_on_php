<?php
session_start();
include "db.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
  header("Location: index.html");
  exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
  $id = $_GET['id'];
  $status = $_GET['status'];

  $sql = "UPDATE leaves SET status='$status' WHERE id=$id";
  if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php");
  } else {
    echo "Error updating status: " . mysqli_error($conn);
  }
} else {
  echo "Invalid request.";
}
?>
