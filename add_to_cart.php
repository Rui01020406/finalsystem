<?php
session_start();
include('config.php');

// Ensure the user is logged in and product_id is sent
if (isset($_POST['product_id']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);

    // Check if the item already exists in the cart for this user
    $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'");
    
    if (mysqli_num_rows($check_cart) > 0) {
        // Increment quantity if it already exists
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
    } else {
        // Add new row if it's a new item
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
    }

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "unauthorized";
}
?>