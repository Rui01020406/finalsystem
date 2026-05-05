<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$user_id = $_SESSION['user_id'];


$cart_query = "SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'";
$cart_res = mysqli_query($conn, $cart_query);

$total_price = 0;
$items = [];
while ($row = mysqli_fetch_assoc($cart_res)) {
    $total_price += ($row['price'] * $row['quantity']);
    $items[] = $row;
}

if (empty($items)) {
    die("Your cart is empty.");
}


$user_query = mysqli_query($conn, "SELECT wallet_balance FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$current_balance = $user_data['wallet_balance'];

if ($current_balance < $total_price) {
    die("Insufficient balance.");
}


mysqli_begin_transaction($conn);

try {
    
    mysqli_query($conn, "UPDATE users SET wallet_balance = wallet_balance - $total_price WHERE id = '$user_id'");

    
    mysqli_query($conn, "INSERT INTO orders (user_id, total_amount, order_date) VALUES ('$user_id', '$total_price', NOW())");
    $order_id = mysqli_insert_id($conn);

    
    foreach ($items as $item) {
        $p_id = $item['product_id'];
        $price = $item['price'];
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, price_at_purchase) VALUES ('$order_id', '$p_id', '$price')");
    }

    
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

    mysqli_commit($conn);
    echo "success";
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "error";
}
?>