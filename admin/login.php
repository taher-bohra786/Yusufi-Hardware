<?php
session_start();
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $admin_name = trim($_POST['admin_name']);
  $password = trim($_POST['password']);

  if ($admin_name != "" && $password != "") {
    $query = "SELECT * FROM admins WHERE admin_name=? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $admin_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
      $row = $result->fetch_assoc();
      // If password is stored hashed use password_verify, else use == 
      if ($password === $row['password']) {
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_name'] = $row['admin_name'];
        header("Location: index.php");
        exit();
      } else {
        $error = "Invalid password.";
      }
    } else {
      $error = "Admin not found.";
    }
  } else {
    $error = "Please enter admin name and password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      display: flex;
      height: 100vh;
      background-color: #0A3D62; /* Primary Dark Blue */
      color: #fff;
    }
    .container {
      display: flex;
      width: 100%;
    }
    .left {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 2rem;
      font-weight: 600;
      background: #0A3D62;
    }
    .right {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #0A3D62;
    }
    .login-box {
      width: 320px;
      padding: 30px;
      background: #2F3542; /* Steel Gray */
      border-radius: 10px;
      box-shadow: 0px 8px 15px rgba(0,0,0,0.3);
    }
    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 1.5rem;
      color: #74B9FF; /* Light Blue */
    }
    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
    }
    .login-box input[type="text"],
    .login-box input[type="password"] {
      background: #F1F2F6; /* Light Gray */
      color: #333;
    }
    .login-box input[type="submit"] {
      background: #E17055; /* Orange CTA */
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box input[type="submit"]:hover {
      background: #d65b3f;
    }
    .error {
      text-align: center;
      color: #E17055;
      font-size: 0.9rem;
      margin-top: 10px;
    }
    .forgot {
      text-align: center;
      margin-top: 15px;
    }
    .forgot a {
      color: #74B9FF;
      text-decoration: none;
    }
  </style>

</head>

<body>
  <div class="container">
    <!-- Left Side Branding -->
    <div class="left">
      <div>
        <img src="logo.png" alt="Logo" style="width:60px; display:block; margin:auto;">
        <p>Bailey and Co.</p>
      </div>
    </div>

    <!-- Right Side Login -->
    <div class="right">
      <div class="login-box">
        <h2>Admin Login</h2>
        <form method="POST" action="">
          <input type="text" name="admin_name" placeholder="Admin Name" required>
          <input type="password" name="password" placeholder="Password" required>
          <input type="submit" value="Login">
        </form>
        <?php if ($error != "") {
          echo "<p class='error'>$error</p>";
        } ?>
        <div class="forgot">
          <a href="forgot_password.php">Forgotten your password?</a>
        </div>
      </div>
    </div>
  </div>
</body>

</html>