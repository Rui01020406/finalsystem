<?php
session_start();
include('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];


if (isset($_POST['add_balance'])) {
    $amount = floatval($_POST['amount']);
    if ($amount > 0) {
        // This line adds the entered amount to your current balance in the DB[cite: 3]
        $update_query = "UPDATE users SET wallet_balance = wallet_balance + $amount WHERE id = '$user_id'";
        if(mysqli_query($conn, $update_query)) {
            $success_msg = "₱" . number_format($amount, 2) . " added to your wallet!";
        }
    }
}


$query = "SELECT username, email, created_at, wallet_balance FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
$wallet_balance = $user_data['wallet_balance'] ?? 0.00;
$_SESSION['wallet_balance'] = $wallet_balance;

$lib_query = "SELECT COUNT(*) as total FROM order_items oi 
              JOIN orders o ON oi.order_id = o.order_id 
              WHERE o.user_id = '$user_id'";
$lib_result = mysqli_query($conn, $lib_query);
$lib_count = mysqli_fetch_assoc($lib_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DeviceHub | <?php echo $username; ?>'s Profile</title>
    <style>
        :root {
            --steam-blue: #1b2838; --steam-dark: #171a21; --steam-light-blue: #67c1f5;
            --steam-text: #c6d4df; --steam-green: #a3d06b; --steam-error: #ff4d4d;
            --steam-dropdown: #3d4450; --profile-gradient: linear-gradient(to right, #203544 0%, #171a21 100%);
            --steam-input: #32353c;
        }
        body { margin: 0; background: var(--steam-blue); color: var(--steam-text); font-family: Arial, sans-serif; }
        .navbar { background: var(--steam-dark); padding: 0 10%; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .nav-main { display: flex; align-items: center; gap: 20px; }
        .nav-main a { color: #dcdcdc; text-decoration: none; font-weight: bold; font-size: 14px; text-transform: uppercase; border-bottom: 3px solid transparent; padding-bottom: 5px; }
        .nav-main a:hover { color: #fff; }
        .user-info-container { display: flex; align-items: center; gap: 20px; }
        .wallet-display { color: var(--steam-light-blue); font-weight: bold; font-size: 13px; }
        .login-label { font-size: 11px; color: #88929b; }
        .dropdown { position: relative; display: inline-block; }
        .dropbtn { background: none; border: none; color: #fff; font-size: 14px; font-weight: bold; text-transform: uppercase; cursor: pointer; }
        .dropdown-content { display: none; position: absolute; background-color: var(--steam-dropdown); min-width: 180px; z-index: 100; right: 0; top: 100%; }
        .dropdown-content a { color: #fff; padding: 12px 16px; text-decoration: none; display: block; font-size: 12px; }
        .dropdown-content a:hover { background-color: var(--steam-light-blue); color: #000; }
        .dropdown:hover .dropdown-content { display: block; }
        .logout-item { color: var(--steam-error) !important; border-top: 1px solid rgba(255,255,255,0.1); }
        .profile-header { background: var(--profile-gradient); padding: 40px 10%; display: flex; align-items: center; gap: 30px; border-bottom: 1px solid #333; }
        .profile-avatar { width: 120px; height: 120px; border: 2px solid var(--steam-light-blue); background: #2a475e; display: flex; align-items: center; justify-content: center; font-size: 50px; color: #fff; }
        .profile-info h1 { margin: 0; font-size: 32px; color: #fff; }
        .profile-info p { margin: 5px 0; color: var(--steam-text); }
        .btn-edit { background: linear-gradient(to bottom, #75b022 5%, #588a1b 95%); color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 2px; display: inline-block; margin-top: 10px; font-size: 13px; }
        .profile-body { padding: 40px 10%; display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }
        .stats-card { background: rgba(0,0,0,0.4); padding: 20px; border-radius: 4px; margin-bottom: 20px; }
        .stats-card h3 { margin-top: 0; border-bottom: 1px solid #444; padding-bottom: 10px; text-transform: uppercase; font-size: 14px; }
        .stat-row { display: flex; justify-content: space-between; margin: 15px 0; }
        .stat-value { color: #fff; font-weight: bold; }
        .wallet-form input { width: 100%; padding: 8px; background: var(--steam-input); border: 1px solid #000; color: #fff; margin-bottom: 10px; border-radius: 2px; box-sizing: border-box; }
        .btn-add { width: 100%; background: var(--steam-light-blue); color: #000; border: none; padding: 8px; font-weight: bold; cursor: pointer; border-radius: 2px; }
        .success-box { color: var(--steam-green); font-size: 12px; margin-bottom: 10px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-main">
        <a href="dashboard.php">STORE</a>
        <a href="library.php">LIBRARY</a>
        <a href="community.php">COMMUNITY</a>
        <div class="dropdown">
            <a href="#" class="dropbtn"><?php echo strtoupper($username); ?> ▾</a>
            <div class="dropdown-content">
                <a href="profile.php">View Profile</a>
                <a href="change_password.php">Change Password</a>
                <a href="logout.php" class="logout-item">Logout Account</a>
            </div>
        </div>
    </div>
    
    <div class="user-info-container">
        <!-- Added ID here so the script can find and update the text[cite: 3] -->
        <span class="wallet-display" id="walletBalance">Wallet Balance: ₱<?php echo number_format($wallet_balance, 2); ?></span>
        <div class="login-label">Logged in as: <b style="color: #fff;"><?php echo $username; ?></b></div>
    </div>
</nav>

<div class="profile-header">
    <div class="profile-avatar"><?php echo substr($username, 0, 1); ?></div>
    <div class="profile-info">
        <h1><?php echo $username; ?></h1>
        <p>Member since: <?php echo date('F Y', strtotime($user_data['created_at'])); ?></p>
        <a href="change_password.php" class="btn-edit">Settings</a>
    </div>
</div>

<div class="profile-body">
    <div class="main-content">
        <div class="stats-card">
            <h3>Recent Activity</h3>
            <p style="font-size: 13px; color: #88929b;">No recent activity to show.</p>
        </div>
    </div>

    <div class="sidebar">
        <div class="stats-card">
            <h3>Add Funds</h3>
            <?php if(isset($success_msg)) echo "<div class='success-box'>$success_msg</div>"; ?>
            <form method="POST" class="wallet-form">
                <input type="number" name="amount" placeholder="Enter amount (₱)" min="1" step="0.01" required>
                <button type="submit" name="add_balance" class="btn-add">Add to Wallet</button>
            </form>
        </div>

        <div class="stats-card">
            <h3>User Summary</h3>
            <div class="stat-row"><span>Account Level</span><span class="stat-value" style="color: var(--steam-light-blue);">1</span></div>
            <div class="stat-row"><span>Products in Library</span><span class="stat-value"><?php echo $lib_count; ?></span></div>
            <div class="stat-row"><span>Email</span><span class="stat-value" style="font-size: 11px;"><?php echo $user_data['email']; ?></span></div>
        </div>
    </div>
</div>

<script>

async function refreshBalance() {
    try {
        const response = await fetch('get_balance.php');
        if (response.ok) {
            const balance = await response.text();
            const display = document.getElementById('walletBalance');
            if (display) { display.innerHTML = `Wallet Balance: ₱${balance}`; }
        }
    } catch (e) { console.error("Balance sync error"); }
}
setInterval(refreshBalance, 5000);
</script>

</body>
</html>