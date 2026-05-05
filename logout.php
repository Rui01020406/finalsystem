<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out | DeviceHub</title>
    <style>
        :root {
            --steam-blue: #1b2838;
            --steam-dark: #171a21;
            --steam-light-blue: #67c1f5;
            --steam-text: #c6d4df;
        }

        body {
            margin: 0;
            padding: 0;
            background: var(--steam-blue);
            color: var(--steam-text);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* Professional Dialog Box */
        .logout-box {
            background: var(--steam-dark);
            padding: 40px;
            border-radius: 4px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border-top: 3px solid var(--steam-light-blue);
            width: 300px;
            animation: fadeIn 0.4s ease-out;
        }

        /* Spinner Animation */
        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-left-color: var(--steam-light-blue);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #fff;
        }

        p {
            font-size: 14px;
            color: #8f98a0;
        }
    </style>
</head>
<body>

    <div class="logout-box">
        <div class="spinner"></div>
        <h2>Logging Out</h2>
        <p>Please wait while we securely end your session...</p>
    </div>

    <script>
        // Briefly display the dialog before redirecting
        setTimeout(function() {
            window.location.href = "index.html";
        }, 2000); // 2-second delay for professional effect
    </script>

</body>
</html>