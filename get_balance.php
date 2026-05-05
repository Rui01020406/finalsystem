<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    echo "0.00";
    exit();
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT wallet_balance FROM users WHERE id = '$user_id'");
$row = mysqli_fetch_assoc($query);

echo number_format($row['wallet_balance'] ?? 0.00, 2);
?>