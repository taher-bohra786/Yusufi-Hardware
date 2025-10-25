<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=login_required");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if ($product_id > 0) {
    // Check if already in cart
    $check_sql = "SELECT quantity FROM cart WHERE user_id=? AND product_id=?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Update quantity
        $row = $check_result->fetch_assoc();
        $newQty = $row['quantity'] + 1;
        $update_sql = "UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("iii", $newQty, $user_id, $product_id);
        $update_stmt->execute();
    } else {
        // Insert new item
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity, created_at) VALUES (?, ?, 1, NOW())";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ii", $user_id, $product_id);
        $insert_stmt->execute();
    }
}

// Redirect back
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
