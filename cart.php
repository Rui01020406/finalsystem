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

$query = "SELECT cart.id as cart_id, products.product_name, products.price, cart.quantity, products.image_path 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $query);

$total_cart_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DeviceHub | Your Cart</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-green: #a3d06b;
            --steam-text: #c6d4df;
            --steam-error: #ff4d4d;
            --steam-modal-bg: #2a475e;
        }

        body { margin: 0; background: var(--steam-blue); color: var(--steam-text); font-family: Arial, sans-serif; }
        
        .navbar { background: var(--steam-dark); padding: 10px 10%; display: flex; justify-content: space-between; align-items: center; }
        .nav-main a { color: #dcdcdc; text-decoration: none; margin-right: 20px; font-weight: bold; font-size: 14px; }
        .nav-main a:hover { color: #fff; }
        
        .wallet-display { color: var(--steam-light-blue); font-weight: bold; font-size: 13px; }

        .cart-container { padding: 40px 10%; max-width: 900px; margin: 0 auto; }
        h2 { color: #fff; text-transform: uppercase; letter-spacing: 2px; }

        .cart-item { 
            background: rgba(0, 0, 0, 0.3); 
            margin-bottom: 10px; 
            padding: 20px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            border-left: 4px solid var(--steam-light-blue);
        }

        .item-details { flex-grow: 1; margin-left: 20px; }
        .item-name { color: #fff; font-size: 18px; font-weight: bold; }
        .item-price { color: var(--steam-green); font-weight: bold; }

        .qty-controls { display: flex; align-items: center; gap: 10px; background: #121a24; padding: 5px 10px; border-radius: 4px; }
        .qty-btn { 
            background: #316282; border: none; color: #fff; 
            width: 25px; height: 25px; cursor: pointer; font-weight: bold; border-radius: 2px;
        }
        .qty-btn:hover { background: var(--steam-light-blue); }
        .qty-num { min-width: 20px; text-align: center; font-weight: bold; color: #fff; }

        .remove-btn { 
            background: transparent; border: 1px solid var(--steam-error); color: var(--steam-error); 
            padding: 8px 15px; cursor: pointer; font-size: 12px; margin-left: 20px;
        }
        .remove-btn:hover { background: var(--steam-error); color: #fff; }

        .cart-summary { 
            background: rgba(0,0,0,0.5); padding: 20px; margin-top: 20px; 
            text-align: right; border-top: 1px solid #333;
        }
        .total-price { font-size: 24px; color: var(--steam-green); font-weight: bold; }
        
        .checkout-btn { 
            background: linear-gradient(to right, #75b022, #588a1b); 
            color: #fff; border: none; padding: 12px 40px; font-weight: bold; 
            cursor: pointer; margin-top: 15px; font-size: 16px; border-radius: 2px;
        }
        .checkout-btn:hover:not(:disabled) { background: #8ed629; }
        .checkout-btn:disabled { background: #444; cursor: not-allowed; opacity: 0.6; }

        .insufficient-funds { color: var(--steam-error); font-size: 13px; margin-top: 10px; display: block; }

        /* MODAL STYLES ADDED */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85); z-index: 1000; justify-content: center; align-items: center;
        }
        .modal-content {
            background: var(--steam-modal-bg); padding: 30px; width: 400px; border-radius: 4px;
            box-shadow: 0 0 20px #000; text-align: center; border-top: 2px solid var(--steam-light-blue);
        }
        .modal-title { font-size: 20px; color: #fff; margin-bottom: 15px; font-weight: bold; text-transform: uppercase; }
        .modal-body { color: var(--steam-text); font-size: 14px; margin-bottom: 25px; line-height: 1.5; }
        .modal-footer { display: flex; gap: 10px; justify-content: center; }
        .modal-btn { padding: 10px 25px; border: none; font-weight: bold; cursor: pointer; border-radius: 2px; }
        .modal-btn-confirm { background: var(--steam-green); color: #000; }
        .modal-btn-cancel { background: #3d4450; color: #fff; }
    </style>
</head>
<body>

<!-- MODAL HTML ADDED -->
<div id="checkoutModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-title">Confirm Purchase</div>
        <div class="modal-body">
            Are you sure you want to purchase these items? This action will deduct the total from your wallet balance.
        </div>
        <div class="modal-footer">
            <button class="modal-btn modal-btn-confirm" id="confirmPurchaseBtn">YES, PURCHASE</button>
            <button class="modal-btn modal-btn-cancel" onclick="closeModal()">CANCEL</button>
        </div>
    </div>
</div>

<div id="successModal" class="modal-overlay">
    <div class="modal-content" style="border-top-color: var(--steam-green);">
        <div class="modal-title" style="color: var(--steam-green);">Success!</div>
        <div class="modal-body">Your order has been placed successfully. Thank you for shopping with DeviceHub!</div>
        <div class="modal-footer">
            <button class="modal-btn modal-btn-confirm" onclick="window.location.href='dashboard.php'">GO TO STORE</button>
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="nav-main">
        <a href="dashboard.php">STORE</a>
        <a href="library.php">LIBRARY</a>
        <a href="community.php">COMMUNITY</a>
    </div>
    <div style="display: flex; gap: 20px; align-items: center;">
        <span class="wallet-display">Your Balance: ₱<?php echo number_format($wallet_balance, 2); ?></span>
        <div style="font-size: 12px;">Logged in as: <b><?php echo $_SESSION['username']; ?></b></div>
    </div>
</nav>

<div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): 
            $subtotal = $row['price'] * $row['quantity'];
            $total_cart_price += $subtotal;
        ?>
        <div class="cart-item">
            <img src="images/<?php echo $row['image_path']; ?>" width="100" height="60" style="object-fit: contain; background: #fff;">
            
            <div class="item-details">
                <div class="item-name"><?php echo $row['product_name']; ?></div>
                <div class="item-price">₱<?php echo number_format($row['price'], 2); ?></div>
            </div>

            <div class="qty-controls">
                <button class="qty-btn" onclick="updateCart('lessen', <?php echo $row['cart_id']; ?>)">−</button>
                <span class="qty-num"><?php echo $row['quantity']; ?></span>
                <button class="qty-btn" onclick="updateCart('add', <?php echo $row['cart_id']; ?>)">+</button>
            </div>

            <button class="remove-btn" onclick="updateCart('remove', <?php echo $row['cart_id']; ?>)">REMOVE</button>
        </div>
        <?php endwhile; ?>

        <div class="cart-summary">
            <div style="color: #88929b; font-size: 14px;">Estimated Total</div>
            <div class="total-price">₱<?php echo number_format($total_cart_price, 2); ?></div>
            
            <?php if ($wallet_balance >= $total_cart_price): ?>
                <button class="checkout-btn" onclick="showConfirm()">Purchase for myself</button>
            <?php else: ?>
                <button class="checkout-btn" disabled>Purchase for myself</button>
                <span class="insufficient-funds">Insufficient funds in your Steam Wallet. <a href="profile.php" style="color: #fff;">Add funds here.</a></span>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div style="padding: 50px; text-align: center; background: rgba(0,0,0,0.2);">
            <p>Your cart is empty.</p>
            <a href="dashboard.php" style="color: var(--steam-light-blue);">Continue shopping</a>
        </div>
    <?php endif; ?>
</div>

<script>

function showConfirm() {
    document.getElementById('checkoutModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('checkoutModal').style.display = 'none';
}


document.getElementById('confirmPurchaseBtn').onclick = function() {
    closeModal();
    executeCheckout();
};

async function updateCart(action, cartId) {
    const formData = new FormData();
    formData.append('action', action);
    formData.append('cart_id', cartId);

    try {
        const response = await fetch('update_cart.php', { method: 'POST', body: formData });
        const result = await response.text();
        if (result.trim() === 'success') {
            location.reload();
        } else {
            alert("Error updating cart.");
        }
    } catch (error) { console.error('Error:', error); }
}

async function executeCheckout() {
    try {
        const response = await fetch('checkout_process.php', { method: 'POST' });
        const result = await response.text();

        if (result.trim() === 'success') {
            document.getElementById('successModal').style.display = 'flex';
        } else {
            alert("Checkout failed: " + result);
        }
    } catch (error) { console.error('Checkout Error:', error); }
}
</script>

</body>
</html>