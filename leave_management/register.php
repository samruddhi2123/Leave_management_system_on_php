<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);

  // Check if username already exists
  $check = "SELECT * FROM students WHERE username='$username'";
  $res = mysqli_query($conn, $check);

if (mysqli_num_rows($res) > 0) {
  // Username already exists
  echo "<script>
          alert('Username already taken. Try another.');
          window.location.href='register.php';
        </script>";
} else {
  $sql = "INSERT INTO students (username, email, password) 
          VALUES ('$username', '$email', '$password')";
  if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Registered successfully! Please login now.');
            window.location.href='login.php';
          </script>";
  } else {
    $error = mysqli_error($conn);
    echo "<script>
            alert('Error occurred: " . addslashes($error) . "');
            window.location.href='register.php';
          </script>";
  }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Leave Management system</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h2>Student Registration</h2>
    <form action="" method="POST">
        <label for="username">Username</label>
        <input type="text" name="username" required><br>
        <label for="email">Email</label>
        <input type="email" name="email" required><br>
        <label for="password">Password</label>
        <input type="password" name="password" required><br>
        <button type="submit">Register</button>
    </form>
    <p>Already Registered? <a href="login.php">Login Here</a></p><br>
  </div>  
  <script src="script.js"></script>
</body>
</html>
