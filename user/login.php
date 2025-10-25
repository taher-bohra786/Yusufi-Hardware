<?php
session_start();
require_once "../config/db.php";

$signup_msg = "";
$login_msg = "";

// ==================== SIGNUP ====================
if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $pincode = trim($_POST['pincode']);
    $password = trim($_POST['password']); // No hashing
    $created_at = date('Y-m-d H:i:s');

    // Check if email or phone already exists
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ? OR phone = ?");
    $check->bind_param("ss", $email, $phone);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $signup_msg = "Email or phone already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, address, city, pincode, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $email, $phone, $password, $address, $city, $pincode, $created_at);

        if ($stmt->execute()) {
            // Auto-login after signup
            $new_user_id = $stmt->insert_id;
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $phone;
            $_SESSION['image'] = null;
            header("Location: ../index.php");
            exit;
        } else {
            $signup_msg = "Signup failed. Please try again.";
        }

        $stmt->close();
    }

    $check->close();
}

// ==================== LOGIN ====================
if (isset($_POST['login'])) {
    $email_or_phone = trim($_POST['identifier']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT user_id, name, email, phone, password, image FROM users WHERE email = ? OR phone = ?");
    $stmt->bind_param("ss", $email_or_phone, $email_or_phone);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $name, $email, $phone, $stored_password, $image);
        $stmt->fetch();

        if ($password === $stored_password) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $phone;
            $_SESSION['image'] = $image;
            header("Location: ../index.php");
            exit;
        } else {
            $login_msg = "Invalid password.";
        }
    } else {
        $login_msg = "User not found.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Signup - ShopX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary: #0A3D62;
            --secondary: #74B9FF;
            --accent: #2F3542;
            --neutral: #F1F2F6;
            --cta: #E17055;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--neutral);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            display: flex;
            width: 900px;
            max-width: 95%;
            border-radius: 10px;
            overflow: hidden;
        }

        .left-panel {
            background: var(--primary);
            color: white;
            padding: 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .left-panel h1 {
            font-size: 2.5rem;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            background: white;
        }

        .tab-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .tab-buttons button {
            flex: 1;
            padding: 10px;
            background: var(--neutral);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .tab-buttons button.active {
            background: var(--cta);
            color: white;
        }

        form {
            display: none;
            flex-direction: column;
            gap: 15px;
        }

        form.active {
            display: flex;
        }

        input {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button[type="submit"] {
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .msg {
            padding: 10px;
            background-color: #ffe0e0;
            border-left: 5px solid red;
            font-size: 0.9em;
            color: #c0392b;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="left-panel">
        <h1>Welcome to ShopX</h1>
        <p>Your one-stop shop for everything.</p>
    </div>

    <div class="right-panel">
        <div class="tab-buttons">
            <button id="loginTab" class="active">Login</button>
            <button id="signupTab">Sign Up</button>
        </div>

        <?php if (!empty($login_msg)): ?>
            <div class="msg"><?= htmlspecialchars($login_msg) ?></div>
        <?php endif; ?>
        <?php if (!empty($signup_msg)): ?>
            <div class="msg"><?= htmlspecialchars($signup_msg) ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" id="loginForm" class="active" autocomplete="off">
            <input type="text" name="identifier" placeholder="Email or Phone" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <!-- Signup Form -->
        <form method="POST" id="signupForm" autocomplete="off">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Full Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="pincode" placeholder="Pincode" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
        </form>
    </div>
</div>

<script>
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    loginTab.addEventListener('click', () => {
        loginTab.classList.add('active');
        signupTab.classList.remove('active');
        loginForm.classList.add('active');
        signupForm.classList.remove('active');
    });

    signupTab.addEventListener('click', () => {
        signupTab.classList.add('active');
        loginTab.classList.remove('active');
        signupForm.classList.add('active');
        loginForm.classList.remove('active');
    });
</script>

</body>
</html>
