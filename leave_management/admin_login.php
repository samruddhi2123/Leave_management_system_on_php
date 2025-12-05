<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login - Leave Management</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h2>Admin Login</h2>
    <form action="login.php" method="POST">
      <label for="username">Username</label>
      <input type="text" name="username" required>

      <label for="password">Password</label>
      <input type="password" name="password" required>

      <input type="hidden" name="role" value="admin">

      <button type="submit">Login</button>
    </form>
    <p><a href="index.html">Back to Main Login</a></p>
  </div>
</body>
</html>
