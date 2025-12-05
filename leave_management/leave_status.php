<?php
session_start();
include "db.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
  header("Location: index.html");
  exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM leaves WHERE username='$username' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leave Status</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Your Leave Applications</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px;">
      <tr>
        <th>Reason</th>
        <th>From</th>
        <th>To</th>
        <th>Status</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo $row['reason']; ?></td>
          <td><?php echo $row['from_date']; ?></td>
          <td><?php echo $row['to_date']; ?></td>
          <td><?php echo $row['status']; ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
  </div>
</body>
</html>

