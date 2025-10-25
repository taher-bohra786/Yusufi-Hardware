<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_admin'])) {
    $admin_id = $_POST['admin_id'];
    $admin_name = trim($_POST['admin_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($admin_name) || empty($email)) {
        $_SESSION['error'] = "Name and email are required";
        header("Location: admin.php");
        exit();
    }
    
    // Check if email already exists (excluding current admin)
    $check_stmt = $conn->prepare("SELECT admin_id FROM admins WHERE email = ? AND admin_id != ?");
    $check_stmt->bind_param("si", $email, $admin_id);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $_SESSION['error'] = "Email already exists";
        header("Location: admin.php");
        exit();
    }
    
    // Get current admin data
    $current_stmt = $conn->prepare("SELECT image FROM admins WHERE admin_id = ?");
    $current_stmt->bind_param("i", $admin_id);
    $current_stmt->execute();
    $current_result = $current_stmt->get_result();
    $current_admin = $current_result->fetch_assoc();
    
    $image = $current_admin['image'];
    
    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../assets/images/admin/";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . $imageName;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                // Delete old image if exists
                if (!empty($image) && file_exists($uploadDir . $image)) {
                    unlink($uploadDir . $image);
                }
                $image = $imageName;
            }
        }
    }
    
    // Update query
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admins SET admin_name = ?, email = ?, password = ?, image = ? WHERE admin_id = ?");
        $stmt->bind_param("ssssi", $admin_name, $email, $hashed_password, $image, $admin_id);
    } else {
        $stmt = $conn->prepare("UPDATE admins SET admin_name = ?, email = ?, image = ? WHERE admin_id = ?");
        $stmt->bind_param("sssi", $admin_name, $email, $image, $admin_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Admin updated successfully";
    } else {
        $_SESSION['error'] = "Error updating admin";
    }
    
    header("Location: admin.php");
    exit();
}
?>