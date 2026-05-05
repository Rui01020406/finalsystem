<?php
session_start();
include('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$balance_query = mysqli_query($conn, "SELECT wallet_balance FROM users WHERE id = '$user_id'");
$balance_data = mysqli_fetch_assoc($balance_query);
$wallet_balance = $balance_data['wallet_balance'] ?? 0.00;
$_SESSION['wallet_balance'] = $wallet_balance;


$cart_count_res = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$user_id'");
$cart_count_row = mysqli_fetch_assoc($cart_count_res);
$cart_count = $cart_count_row['total'] ?? 0;


$cat_list_res = mysqli_query($conn, "SELECT DISTINCT category FROM products WHERE category IS NOT NULL");


$featured_res = mysqli_query($conn, "SELECT * FROM products WHERE product_name = 'ASUS TUF VG249Q' LIMIT 1");
$featured = mysqli_fetch_assoc($featured_res);

$recommended_res = mysqli_query($conn, "SELECT * FROM products WHERE product_name != 'ASUS TUF VG249Q' ORDER BY RAND() LIMIT 3");


$search_query = "";
$category_filter = $_GET['category'] ?? "";

if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM products WHERE product_name != 'ASUS TUF VG249Q' AND (product_name LIKE '%$search_query%' OR category LIKE '%$search_query%')";
} elseif (!empty($category_filter)) {
    $cat_safe = mysqli_real_escape_string($conn, $category_filter);
    $query = "SELECT * FROM products WHERE category = '$cat_safe'";
} else {
    $query = "SELECT * FROM products WHERE product_name != 'ASUS TUF VG249Q'";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeviceHub | Store</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-green: #a3d06b;
            --steam-text: #c6d4df;
            --steam-error: #ff4d4d;
            --steam-dropdown: #3d4450;
        }

        body { margin: 0; padding: 0; background: var(--steam-blue); color: var(--steam-text); font-family: Arial, sans-serif; overflow-x: hidden; }

        
        .navbar { background: var(--steam-dark); height: 104px; display: flex; flex-direction: column; padding: 0 10%; }
        .nav-top { display: flex; justify-content: flex-end; padding: 10px 0; font-size: 11px; gap: 20px; align-items: center; }
        .wallet-display { color: var(--steam-light-blue); font-weight: bold; }
        .nav-main { display: flex; gap: 20px; align-items: center; text-transform: uppercase; font-weight: bold; font-size: 14px; }
        .nav-main a { color: #dcdcdc; text-decoration: none; border-bottom: 3px solid transparent; padding-bottom: 5px; }
        .nav-main a:hover { color: #fff; }
        .nav-main a.active { color: #fff; border-bottom: 3px solid var(--steam-light-blue); }

        
        .store-header { background: rgba(0, 0, 0, 0.2); padding: 20px 10%; display: flex; justify-content: space-between; align-items: center; }
        .dropdown { position: relative; display: inline-block; }
        .dropbtn { background: none; border: none; color: #fff; font-size: 13px; cursor: pointer; padding: 5px 0; }
        .dropdown-content { 
            display: none; 
            position: absolute; 
            background-color: var(--steam-dropdown); 
            min-width: 180px; 
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.5); 
            z-index: 100; 
            top: 100%;
        }
        .dropdown-content a { color: #fff; padding: 12px 16px; text-decoration: none; display: block; font-size: 12px; }
        .dropdown-content a:hover { background-color: var(--steam-light-blue); color: #000; }
        .dropdown:hover .dropdown-content { display: block; }

        
        .search-box { background: #316282; padding: 2px; border-radius: 3px; display: flex; }
        .search-box input { background: #204056; border: none; padding: 8px; color: #fff; width: 300px; }
        .cart-btn { background: #214b6b; color: var(--steam-light-blue); padding: 8px 15px; border-radius: 2px; text-decoration: none; font-size: 13px; }
        
        .main-content { padding: 40px 10%; background: url('Background.jpg') no-repeat center top; background-attachment: fixed; }
        .section-title { font-size: 14px; text-transform: uppercase; color: #fff; margin-bottom: 15px; font-weight: bold; }

        
        .carousel { display: flex; height: 350px; background: var(--steam-dark); box-shadow: 0 0 20px rgba(0,0,0,0.5); margin-bottom: 40px; }
        .carousel-left { width: 65%; position: relative; background: #fff; overflow: hidden; }
        .carousel-left img { width: 100%; height: 100%; object-fit: contain; transition: transform 0.5s ease; }
        .carousel:hover .carousel-left img { transform: scale(1.05); }

        .recommended-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 50px; }
        .rec-card { background: rgba(0, 0, 0, 0.3); display: flex; gap: 15px; padding: 10px; border: 1px solid rgba(255,255,255,0.05); transition: transform 0.3s ease, background 0.3s ease; }
        .rec-card:hover { transform: scale(1.05); background: rgba(255, 255, 255, 0.08); z-index: 10; }

        .all-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .product-card { background: rgba(0, 0, 0, 0.3); padding: 15px; border: 1px solid rgba(255,255,255,0.05); display: flex; flex-direction: column; transition: transform 0.3s ease, background 0.3s ease; }
        .product-card:hover { transform: scale(1.05); background: rgba(255, 255, 255, 0.08); box-shadow: 0 10px 20px rgba(0,0,0,0.4); z-index: 10; }

        .buy-btn { background: linear-gradient(to right, #75b022, #588a1b); border: none; color: #fff; padding: 10px; cursor: pointer; width: 100%; margin-top: auto; font-weight: bold; transition: filter 0.2s; }
        .buy-btn:hover { filter: brightness(1.2); }
        .price-text { color: var(--steam-green); font-weight: bold; margin-bottom: 10px; }

        
        #toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .toast {
            background: #478d3c; 
            color: white;
            padding: 16px 24px;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            animation: slideIn 0.5s ease forwards, fadeOut 0.5s ease 2.5s forwards;
            border-left: 5px solid #2e5d26;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: translateY(-20px); } }
    </style>
</head>
<body>

<div id="toast-container"></div>

<nav class="navbar">
    <div class="nav-top">
        <!-- Added ID here for targeting via JS -->
        <span class="wallet-display" id="walletBalance">Wallet Balance: ₱<?php echo number_format($wallet_balance, 2); ?></span>
        <span>Logged in as: <b><?php echo $_SESSION['username']; ?></b></span>
    </div>
    <div class="nav-main">
        <a href="dashboard.php" class="active">Store</a>
        <a href="library.php">Library</a>
        <a href="community.php">Community</a>
        <div class="dropdown">
            <a href="#" class="dropbtn"><?php echo strtoupper($_SESSION['username']); ?> ▾</a>
            <div class="dropdown-content">
                <a href="profile.php">View Profile</a>
                <a href="logout.php" style="color:var(--steam-error) !important; border-top: 1px solid rgba(255,255,255,0.1);">Logout Account</a>
            </div>
        </div>
    </div>
</nav>



<div class="store-header">
    <div style="display:flex; gap: 20px;">
        <div class="dropdown">
            <button class="dropbtn">Browse ▾</button>
            <div class="dropdown-content">
                <a href="dashboard.php">New Releases</a>
                <a href="dashboard.php">Specials</a>
            </div>
        </div>

        <div class="dropdown">
            <button class="dropbtn">Categories ▾</button>
            <div class="dropdown-content">
                <a href="dashboard.php">All Products</a>
                <?php while($cat = mysqli_fetch_assoc($cat_list_res)): ?>
                    <a href="dashboard.php?category=<?php echo urlencode($cat['category']); ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div style="display:flex; gap: 15px; align-items: center;">
        <form class="search-box" action="dashboard.php" method="GET">
            <input type="text" name="search" placeholder="search the store" value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" style="background:#67c1f5; border:none; color:#fff; cursor:pointer; padding:0 10px;">🔍</button>
        </form>
        <a href="cart.php" class="cart-btn">🛒 Cart (<span id="count"><?php echo $cart_count; ?></span>)</a>
    </div>
</div>

<div class="main-content">
    <!-- ... (Carousel and Products Grid) ... -->
    <?php if($search_query == "" && empty($category_filter) && $featured): ?>
    <div class="section-title">Featured & Recommended</div>
    <div class="carousel">
        <div class="carousel-left"><img src="images/Asus tuf 1.png" alt="Featured"></div>
        <div class="carousel-right" style="padding: 20px; display:flex; flex-direction:column;">
            <h2 style="margin:0;"><?php echo htmlspecialchars($featured['product_name']); ?></h2>
            <p style="font-size:12px; color:#8ba0b1;">Top rated performance for competitive gaming.</p>
            <div style="color: #fff; font-weight: bold; font-size: 24px; margin-top: auto; margin-bottom: 15px;">₱<?php echo number_format($featured['price'], 2); ?></div>
            <button class="buy-btn" onclick="addToCart(<?php echo $featured['id']; ?>)">Add to Cart</button>
        </div>
    </div>

    <div class="section-title">Recommended For You</div>
    <div class="recommended-grid">
        <?php while($rec = mysqli_fetch_assoc($recommended_res)): ?>
        <div class="rec-card">
            <div style="width:100px; height:60px; background:#fff; flex-shrink:0;">
                <img src="images/<?php echo htmlspecialchars($rec['image_path']); ?>" width="100%" height="100%" style="object-fit:contain;">
            </div>
            <div class="rec-info" style="flex-grow: 1;">
                <h4 style="margin:0; font-size:13px; color: #fff;"><?php echo htmlspecialchars($rec['product_name']); ?></h4>
                <div style="color:var(--steam-green); font-size:12px; font-weight:bold;">₱<?php echo number_format($rec['price'], 2); ?></div>
                <button class="buy-btn" style="padding: 5px; font-size: 10px; margin-top: 5px;" onclick="addToCart(<?php echo $rec['id']; ?>)">+ Cart</button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <div class="section-title"><?php echo !empty($category_filter) ? "Category: ".htmlspecialchars($category_filter) : "All Products"; ?></div>
    <div class="all-products-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <div style="height:120px; background:#fff; margin-bottom: 10px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                    <img src="images/<?php echo htmlspecialchars($row['image_path']); ?>" width="100%" height="100%" style="object-fit:contain;">
                </div>
                <h3 style="font-size:15px; margin: 5px 0;"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                <div class="price-text">₱<?php echo number_format($row['price'], 2); ?></div>
                <button class="buy-btn" onclick="addToCart(<?php echo $row['id']; ?>)">Add to Cart</button>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>

async function refreshBalance() {
    try {
        const response = await fetch('get_balance.php');
        const balance = await response.text();
        const display = document.getElementById('walletBalance');
        if (display) {
            display.innerHTML = `Wallet Balance: ₱${balance}`;
        }
    } catch (e) { console.error("Balance sync error"); }
}


setInterval(refreshBalance, 5000);

function showToast(message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `<span>✔</span> ${message}`;
    container.appendChild(toast);
    setTimeout(() => { toast.remove(); }, 3000);
}

async function addToCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    try {
        const response = await fetch('add_to_cart.php', { method: 'POST', body: formData });
        const result = await response.text();
        if (result.trim() === 'success') {
            const countSpan = document.getElementById('count');
            countSpan.innerText = parseInt(countSpan.innerText) + 1;
            showToast('Successfully added to cart!');
        }
    } catch (error) { console.error('Fetch Error:', error); }
}
</script>
</body>
</html>