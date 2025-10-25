<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Handle image upload if any
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = '../uploads/';
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $image_name;
        }
    }

    // Build query
    if ($image_path) {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, image=? WHERE user_id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $image_path, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE user_id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
    }

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        echo "Error updating customer.";
    }
}
?>
