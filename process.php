<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    // --- REGISTRATION ---
    if ($action === 'register') {
        $username = mysqli_real_escape_string($conn, $_POST['reg_user']);
        $email = mysqli_real_escape_string($conn, $_POST['reg_email']);
        $password = password_hash($_POST['reg_pass'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        
        if (mysqli_query($conn, $sql)) {
            echo "Success: Account created! You can now Sign In.";
        } else {
            echo "Error: Username or Email already exists.";
        }
    }

    // --- LOGIN ---
    if ($action === 'login') {
        $username = mysqli_real_escape_string($conn, $_POST['user']);
        $password = $_POST['pass'];

        $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                echo "Success: Authorized.";
            } else {
                echo "Error: Invalid password.";
            }
        } else {
            echo "Error: Account not found.";
        }
    }
}
?>