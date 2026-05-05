<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

if (isset($_POST['action']) && isset($_POST['cart_id'])) {
    $cart_id = mysqli_real_escape_string($conn, $_POST['cart_id']);
    $user_id = $_SESSION['user_id'];
    $action = $_POST['action'];

    if ($action == 'add') {
        
        $stock_check = "SELECT products.stock_quantity, cart.quantity 
                        FROM cart 
                        JOIN products ON cart.product_id = products.id 
                        WHERE cart.id = '$cart_id' AND cart.user_id = '$user_id'";
        
        $res = mysqli_query($conn, $stock_check);
        $data = mysqli_fetch_assoc($res);

        if ($data && $data['quantity'] < $data['stock_quantity']) {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id = '$cart_id' AND user_id = '$user_id'");
            echo "success";
        } else {
            echo "Error: Not enough stock available.";
        }
    } 
    elseif ($action == 'lessen') {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity - 1 WHERE id = '$cart_id' AND user_id = '$user_id' AND quantity > 1");
        echo "success";
    } 
    elseif ($action == 'remove') {
        mysqli_query($conn, "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'");
        echo "success";
    }
} else {
    echo "Invalid request";
}
?>