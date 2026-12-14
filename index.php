<?php
session_start();
include("db.php");

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
  if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $_SESSION['username'] = $row['username'];
    header("Location: dashboard.php");
  } else {
    $error = "Invalid email or password!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <style>
    body { background: #b3d9ff; font-family: Arial; display: flex; justify-content: center; padding-top: 50px; }
    .card { background: #f2f2f2; padding: 30px 40px; border-radius: 8px; text-align: center; }
    h2 { color: #0066cc; margin-top: 0; }
    input { width: 280px; padding: 10px; margin: 8px 0; border: 1px solid #000; border-radius: 4px; font-size: 14px; }
    button { width: 300px; padding: 12px; background: #0066cc; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; margin-top: 10px; }
    a { color: #0066cc; text-decoration: none; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Welcome Back</h2>
    <?php if (isset($error)) echo "<p style='color:red; font-size:14px;'>$error</p>"; ?>
    <form method="post">
      <div style="text-align:left; margin:5px 0; font-size:14px;">Email</div>
      <input type="email" name="email" placeholder="Enter email" required><br>
      <div style="text-align:left; margin:10px 0 5px; font-size:14px;">Password</div>
      <input type="password" name="password" placeholder="Enter password" required><br>
      <button type="submit" name="login">Login</button>
    </form>
    <p style="margin-top:15px; font-size:14px;">Don't have an account? <a href="register.php">Register</a></p>
  </div>
</body>
</html>