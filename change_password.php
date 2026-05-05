<?php
session_start();
include('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    $query = "SELECT password FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if (password_verify($current_password, $row['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = '$hashed_password' WHERE id = '$user_id'";
            
            if (mysqli_query($conn, $update_query)) {
                $success = "Password updated successfully!";
            } else {
                $error = "Error updating password.";
            }
        } else {
            $error = "New passwords do not match.";
        }
    } else {
        $error = "Current password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DeviceHub | Settings</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-text: #c6d4df;
            --steam-green: #a3d06b;
            --steam-error: #ff4d4d;
            --steam-dropdown: #3d4450;
            --steam-input: #32353c;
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
        .nav-main a { color: #dcdcdc; text-decoration: none; font-weight: bold; font-size: 14px; text-transform: uppercase; border-bottom: 3px solid transparent; padding-bottom: 5px; }
        .nav-main a:hover { color: #fff; }

        .login-label { font-size: 11px; color: #88929b; }

        .dropdown { position: relative; display: inline-block; }
        .dropbtn { background: none; border: none; color: #fff; font-size: 14px; font-weight: bold; text-transform: uppercase; cursor: pointer; }
        .dropdown-content { display: none; position: absolute; background-color: var(--steam-dropdown); min-width: 180px; z-index: 100; right: 0; top: 100%; }
        .dropdown-content a { color: #fff; padding: 12px 16px; text-decoration: none; display: block; font-size: 12px; }
        .dropdown-content a:hover { background-color: var(--steam-light-blue); color: #000; }
        .dropdown:hover .dropdown-content { display: block; }

        .settings-container { padding: 40px 10%; max-width: 500px; margin: 0 auto; }
        .form-card { background: rgba(0,0,0,0.4); padding: 30px; border-radius: 4px; }
        h2 { color: #fff; text-transform: uppercase; margin-bottom: 25px; border-bottom: 1px solid #333; padding-bottom: 10px; }

        .input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 13px; color: var(--steam-light-blue); text-transform: uppercase; }
        
        input {
            width: 100%;
            padding: 10px;
            background: var(--steam-input);
            border: 1px solid #000;
            color: #fff;
            border-radius: 2px;
            box-sizing: border-box;
        }
        input:focus { outline: 1px solid var(--steam-light-blue); }

        .btn-save {
            background: linear-gradient(to right, #47bfff 0%, #1a44c2 100%);
            color: #fff;
            border: none;
            padding: 12px 25px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            border-radius: 2px;
        }
        .btn-save:hover { filter: brightness(1.2); }

        .msg { padding: 10px; margin-bottom: 20px; border-radius: 2px; font-size: 14px; text-align: center; }
        .msg-error { background: rgba(255, 77, 77, 0.2); color: var(--steam-error); border: 1px solid var(--steam-error); }
        .msg-success { background: rgba(163, 208, 107, 0.2); color: var(--steam-green); border: 1px solid var(--steam-green); }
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
    
    <div class="login-label">
        Logged in as: <b style="color: #fff;"><?php echo $username; ?></b>
    </div>
</nav>

<div class="settings-container">
    <div class="form-card">
        <h2>Change Password</h2>

        <?php if($error): ?>
            <div class="msg msg-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="msg msg-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>
            
            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <div class="input-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn-save">Update Password</button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="profile.php" style="color: #88929b; text-decoration: none; font-size: 13px;">← Back to Profile</a>
        </div>
    </div>
</div>

</body>
</html>