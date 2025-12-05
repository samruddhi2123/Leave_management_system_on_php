<?php
session_start();
include "db.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
  header("Location: index.html");
  exit();
}

$sql = "SELECT * FROM leaves ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container" style="overflow-x: auto;">
    <h2>Admin Dashboard</h2>
    <h3>All Leave Requests</h3>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
      <tr>
        <th>Student</th>
        <th>Reason</th>
        <th>From</th>
        <th>To</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>

      <?php while($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo $row['username']; ?></td>
        <td><?php echo $row['reason']; ?></td>
        <td><?php echo $row['from_date']; ?></td>
        <td><?php echo $row['to_date']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td>
          <?php if ($row['status'] == 'Pending'): ?>
            <a href="approve_leave.php?id=<?php echo $row['id']; ?>&status=Approved">Approve</a> |
            <a href="approve_leave.php?id=<?php echo $row['id']; ?>&status=Rejected">Reject</a>
          <?php else: ?>
            <?php echo $row['status']; ?>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>

    <p><a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
