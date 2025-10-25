<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $admin_name = trim($_POST['admin_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($admin_name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: admins.php");
        exit();
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: admins.php");
        exit();
    }
    
    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT admin_id FROM admins WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $_SESSION['error'] = "Email already exists";
        header("Location: admins.php");
        exit();
    }
    
    // Handle image upload
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../assets/images/";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . $imageName;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $image = $imageName;
            }
        }
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin
    $stmt = $conn->prepare("INSERT INTO admins (admin_name, email, password, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $admin_name, $email, $hashed_password, $image);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Admin added successfully";
    } else {
        $_SESSION['error'] = "Error adding admin";
    }
    
    header("Location: admins.php");
    exit();
}
?>