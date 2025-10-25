<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'];
    
    // Prevent self-deletion
    if ($admin_id == $_SESSION['admin_id']) {
        $_SESSION['error'] = "You cannot delete your own account";
        header("Location: admin.php");
        exit();
    }
    
    // Get admin image for deletion
    $stmt = $conn->prepare("SELECT image FROM admins WHERE admin_id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    // Delete admin
    $delete_stmt = $conn->prepare("DELETE FROM admins WHERE admin_id = ?");
    $delete_stmt->bind_param("i", $admin_id);
    
    if ($delete_stmt->execute()) {
        // Delete image file if exists
        if (!empty($admin['image'])) {
            $imagePath = "../assets/images/" . $admin['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $_SESSION['success'] = "Admin deleted successfully";
    } else {
        $_SESSION['error'] = "Error deleting admin";
    }
    
    header("Location: admin.php");
    exit();
}
?>