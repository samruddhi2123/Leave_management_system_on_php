<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);
  $role = $_POST['role'];

if ($role == 'admin') {
  // Hardcoded Admin Login (or you can store in DB)
  if ($username === 'admin' && $password === 'admin123') {
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'admin';
    header("Location: admin_dashboard.php");
    exit();
  } else {
    echo "<script>alert('Invalid admin credentials.'); window.location.href='login.php';</script>";
  }
} else {
  // Student Login
  $sql = "SELECT * FROM students WHERE username='$username' AND password='$password'";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) == 1) {
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'student';
    header("Location: dashboard.php");
    exit();
  } else {
    echo "<script>alert('Invalid username or password.'); window.location.href='login.php';</script>";
  }
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Leave Management System</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" required><br>
            <label for="password">Password</label>
            <input type="password" name="password" required><br>
            <label for="role">Login As</label>
            <select name="role" required>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select><br>
            <button type="submit">Login</button><br>        
        </form>
        <p>Not registered? <a href="register.php">Register Here</a></p><br>
    </div>
    <script src="script.js"></script>
</body>
</html>
