<?php
session_start();
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-body">
    <div class="login-container">
        <h1 class="login-title">Login</h1>
        <form id="loginForm" action="db_login.php" method="post">
            <div class="form-group">
                <input type="email" class="form-input" placeholder="Email:" name="email" id="email" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-input" placeholder="Password:" name="password" id="password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
            <button type="button" class="login-btn" onclick="window.location.href='register.php'">Register</button>
            <?php if (!empty($error)): ?>
                <div class="error" style="display:block; color:red; margin-top:10px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
        </form>

    </div>
</body>
</html>
