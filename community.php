<?php
session_start();
include('config.php'); 

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}


$query = "SELECT r.*, u.username, p.product_name, p.image_path 
          FROM reviews r 
          JOIN users u ON r.user_id = u.id 
          JOIN products p ON r.product_id = p.id 
          ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DeviceHub | Community</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-text: #c6d4df;
            --steam-error: #ff4d4d;
            --steam-dropdown: #3d4450;
        }

        body { margin: 0; padding: 0; background: var(--steam-blue); color: var(--steam-text); font-family: Arial, sans-serif; }
        
        
        .navbar { background: var(--steam-dark); height: 104px; display: flex; flex-direction: column; padding: 0 10%; }
        .nav-top { display: flex; justify-content: flex-end; padding: 10px 0; font-size: 11px; gap: 15px; }
        
        .nav-main { display: flex; gap: 20px; align-items: center; text-transform: uppercase; font-weight: bold; font-size: 14px; }
        .nav-main a { color: #dcdcdc; text-decoration: none; border-bottom: 3px solid transparent; padding-bottom: 5px; }
        .nav-main a:hover { color: #fff; }
        .nav-main a.active { color: #fff; border-bottom: 3px solid var(--steam-light-blue); }

        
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
            top: 100%;
        }
        .dropdown-content a { 
            color: #fff; 
            padding: 12px 16px; 
            text-decoration: none; 
            display: block; 
            font-size: 12px; 
            text-transform: none; 
            font-weight: normal;
        }
        .dropdown-content a:hover { background-color: var(--steam-light-blue); color: #000; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown:hover .dropbtn { color: #fff; }

        .logout-item { color: var(--steam-error) !important; border-top: 1px solid rgba(255,255,255,0.1); }

        
        .container { padding: 40px 10%; }
        .review-card { 
            background: rgba(0, 0, 0, 0.4); 
            border: 1px solid rgba(255,255,255,0.1);
            padding: 20px; 
            margin-bottom: 20px; 
            display: flex; 
            gap: 20px;
        }
        .prod-thumb { width: 100px; height: 100px; background: #fff; padding: 5px; border-radius: 4px; }
        .prod-thumb img { width: 100%; height: 100%; object-fit: contain; }
        .stars { color: #f39c12; font-size: 18px; margin: 5px 0; }
        .user-tag { color: var(--steam-light-blue); font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-top">
        <span>Logged in as: <b><?php echo $_SESSION['username']; ?></b></span>
    </div>
    <div class="nav-main">
        <a href="dashboard.php">Store</a>
        <a href="library.php">Library</a> 
        <a href="community.php" class="active">Community</a>
        
        <!-- RUI DROPDOWN MENU -->
        <div class="dropdown">
            <a href="#" class="dropbtn"><?php echo strtoupper($_SESSION['username']); ?> ▾</a>
            <div class="dropdown-content">
                <a href="profile.php">View Profile</a>
                <a href="change_password.php">Change Password</a>
                <a href="logout.php" class="logout-item">Logout Account</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <h1 style="color: #fff;">Global Activity</h1>
    <p>Ratings and reviews from the DeviceHub community.</p>
    <hr style="border: 0.5px solid #2a475e; margin-bottom: 30px;">

    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="review-card">
        <div class="prod-thumb">
            <img src="images/<?php echo htmlspecialchars($row['image_path']); ?>" onerror="this.src='https://via.placeholder.com/100'">
        </div>
        <div>
            <div style="font-size: 13px; color: #8f98a0;">
                <span class="user-tag"><?php echo htmlspecialchars($row['username']); ?></span> 
                rated <b><?php echo htmlspecialchars($row['product_name']); ?></b>
            </div>
            <div class="stars">
                <?php echo str_repeat("★", $row['rating']) . str_repeat("☆", 5 - $row['rating']); ?>
            </div>
            <p style="font-style: italic; color: #fff;">"<?php echo htmlspecialchars($row['comment']); ?>"</p>
            <div style="font-size: 11px; color: #566471;">Posted on <?php echo date('F j, Y', strtotime($row['created_at'])); ?></div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>