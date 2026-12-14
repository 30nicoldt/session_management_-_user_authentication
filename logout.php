<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
  <style>
    body { background: #b3d9ff; font-family: Arial; display: flex; justify-content: center; padding-top: 100px; }
    .card { background: #f2f2f2; padding: 40px 50px; border-radius: 8px; text-align: center; }
    h2 { color: #0066cc; margin-top: 0; }
    button { padding: 12px 25px; background: #0066cc; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; margin-top: 15px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Logged Out</h2>
    <p>You have been successfully logged out.</p>
    <a href="index.php"><button>Return to Login</button></a>
  </div>
</body>
</html>