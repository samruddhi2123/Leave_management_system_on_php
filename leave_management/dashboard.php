<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
  header("Location: index.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

    <form action="apply_leave.php" method="POST">
      <label for="reason">Leave Reason:</label>
      <textarea name="reason" rows="4" required></textarea>

      <label for="from">From Date:</label>
      <input type="date" name="from_date" required>

      <label for="to">To Date:</label>
      <input type="date" name="to_date" required>

      <button type="submit">Apply Leave</button>
    </form>

    <p><a href="leave_status.php">Check Leave Status</a></p>
    <p><a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
