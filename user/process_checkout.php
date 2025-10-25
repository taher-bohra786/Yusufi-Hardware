<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 🟢 Get form data safely
$fullname = $_POST['fullname'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$address  = $_POST['address'] ?? '';
$city     = $_POST['city'] ?? '';
$pincode  = $_POST['pincode'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';

// Fetch cart items
$sql = "SELECT c.cart_id, c.product_id, c.quantity, p.price 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: cart.php?msg=empty");
    exit;
}

// Calculate total
$total_amount = 0;
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $lineTotal = $row['price'] * $row['quantity'];
    $total_amount += $lineTotal;
    $cart_items[] = $row;
}

// 🟢 Insert order with address, city, pincode
$order_sql = "INSERT INTO orders (user_id, total_amount, order_status, address, city, pincode) 
              VALUES (?, ?, 'Pending', ?, ?, ?)";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("idsss", $user_id, $total_amount, $address, $city, $pincode);
$order_stmt->execute();
$order_id = $order_stmt->insert_id;

// Insert order items
$item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
$item_stmt = $conn->prepare($item_sql);

foreach ($cart_items as $item) {
    $item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
    $item_stmt->execute();
}

// Clear cart
$delete_sql = "DELETE FROM cart WHERE user_id = ?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param("i", $user_id);
$delete_stmt->execute();

// ✅ Redirect to order complete page
header("Location: order_complete.php?order_id=" . $order_id);
exit;
