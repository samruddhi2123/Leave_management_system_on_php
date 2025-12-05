<?php
session_start();
include "db.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
  header("Location: index.html");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_SESSION['username'];
  $reason = mysqli_real_escape_string($conn, $_POST['reason']);
  $from_date = $_POST['from_date'];
  $to_date = $_POST['to_date'];
  $status = "Pending";

  $sql = "INSERT INTO leaves (username, reason, from_date, to_date, status)
          VALUES ('$username', '$reason', '$from_date', '$to_date', '$status')";

if (mysqli_query($conn, $sql)) {
  echo "<script>
          alert('Leave applied successfully!');
          window.location.href='dashboard.php';
        </script>";
} else {
  $error = mysqli_error($conn);
  echo "<script>
          alert('Error occurred: " . addslashes($error) . "');
          window.location.href='apply_leave.php';
        </script>";
}
}
?>
