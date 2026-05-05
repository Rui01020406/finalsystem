<?php
session_start();
include('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- DYNAMIC WALLET BALANCE START ---
// Fetch the live balance from the users table so it reflects recent purchases
$balance_query = mysqli_query($conn, "SELECT wallet_balance FROM users WHERE id = '$user_id'");
$balance_data = mysqli_fetch_assoc($balance_query);
$wallet_balance = $balance_data['wallet_balance'] ?? 0.00;

// Sync session just in case
$_SESSION['wallet_balance'] = $wallet_balance;
// --- DYNAMIC WALLET BALANCE END ---

// Query to fetch purchase history (This matches your existing table structure)
$query = "SELECT p.product_name, oi.price_at_purchase, o.order_date, p.image_path 
          FROM orders o 
          JOIN order_items oi ON o.order_id = oi.order_id 
          JOIN products p ON oi.product_id = p.id 
          WHERE o.user_id = '$user_id' 
          ORDER BY o.order_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DeviceHub | My Library</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-text: #c6d4df;
            --steam-green: #a3d06b;
            --steam-error: #ff4d4d;
            --steam-dropdown: #3d4450;
        }

        body { margin: 0; background: var(--steam-blue); color: var(--steam-text); font-family: Arial, sans-serif; }
        
        .navbar { 
            background: var(--steam-dark); 
            padding: 0 10%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            height: 70px; 
        }
        
        .nav-main { display: flex; align-items: center; gap: 20px; }
        .nav-main a { 
            color: #dcdcdc; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 14px; 
            text-transform: uppercase; 
            border-bottom: 3px solid transparent;
            padding-bottom: 5px;
        }
        .nav-main a.active { color: #fff; border-bottom: 3px solid var(--steam-light-blue); }
        .nav-main a:hover { color: #fff; }

        .user-info-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .wallet-display { 
            color: var(--steam-light-blue); 
            font-weight: bold; 
            font-size: 13px;
        }

        .login-label {
            font-size: 11px; 
            color: #88929b;
        }

        .dropdown { position: relative; display: inline-block; }
        .dropbtn { 
            background: none; 
            border: none; 
            color: #dcdcdc; 
            font-size: 14px; 
            font-weight: bold; 
            text-transform: uppercase; 
            cursor: pointer; 
            padding: 5px 0;
            text-decoration: none;
        }
        .dropdown-content { 
            display: none; 
            position: absolute; 
            background-color: var(--steam-dropdown); 
            min-width: 180px; 
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.5); 
            z-index: 100; 
            right: 0; 
            top: 100%;
        }
        .dropdown-content a { 
            color: #fff; 
            padding: 12px 16px; 
            text-decoration: none; 
            display: block; 
            font-size: 12px; 
        }
        .dropdown-content a:hover { background-color: var(--steam-light-blue); color: #000; }
        .dropdown:hover .dropdown-content { display: block; }

        .logout-item { color: var(--steam-error) !important; border-top: 1px solid rgba(255,255,255,0.1); }

        .library-container { padding: 40px 10%; max-width: 1000px; margin: 0 auto; }
        h2 { color: #fff; text-transform: uppercase; letter-spacing: 2px; border-bottom: 1px solid #333; padding-bottom: 10px; }

        .history-item { 
            background: rgba(0, 0, 0, 0.3); 
            margin-bottom: 5px; 
            padding: 15px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            transition: 0.2s;
        }
        .history-item:hover { background: rgba(255, 255, 255, 0.05); }

        .item-info { display: flex; align-items: center; gap: 20px; }
        .purchase-date { font-size: 12px; color: #88929b; }
        .product-title { color: #fff; font-weight: bold; font-size: 16px; }
        .purchase-price { color: var(--steam-green); font-family: 'Courier New', Courier, monospace; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-main">
        <a href="dashboard.php">STORE</a>
        <a href="library.php" class="active">LIBRARY</a>
        <a href="community.php">COMMUNITY</a>
        
        <div class="dropdown">
            <a href="#" class="dropbtn"><?php echo strtoupper($_SESSION['username']); ?> ▾</a>
            <div class="dropdown-content">
                <a href="profile.php">View Profile</a>
                <a href="change_password.php">Change Password</a>
                <a href="logout.php" class="logout-item">Logout Account</a>
            </div>
        </div>
    </div>
    
    <div class="user-info-container">
        <span class="wallet-display">Wallet Balance: ₱<?php echo number_format($wallet_balance, 2); ?></span>
        <div class="login-label">
            Logged in as: <b style="color: #fff;"><?php echo $_SESSION['username']; ?></b>
        </div>
    </div>
</nav>

<div class="library-container">
    <h2>Purchase History</h2> <!-- Updated title for clarity -->

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="history-item">
            <div class="item-info">
                <img src="images/<?php echo htmlspecialchars($row['image_path']); ?>" width="80" height="45" style="object-fit: contain; background: #fff; padding: 2px;" onerror="this.src='https://via.placeholder.com/80x45'">
                <div>
                    <div class="product-title"><?php echo htmlspecialchars($row['product_name']); ?></div>
                    <div class="purchase-date">Purchased: <?php echo date('M d, Y', strtotime($row['order_date'])); ?></div>
                </div>
            </div>
            <div class="purchase-price">₱<?php echo number_format($row['price_at_purchase'], 2); ?></div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="padding: 50px; text-align: center; background: rgba(0,0,0,0.2);">
            <p>You haven't purchased anything yet.</p>
            <a href="dashboard.php" style="color: var(--steam-light-blue);">Visit the Store</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>