<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Choose</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="choose-body">
    <div class="welcome"><?php echo "Welcome, " . htmlspecialchars($_SESSION['fullName'] ?? 'User') . "!"; ?></div>
    <a href="index.php" class="logout-btn">Logout</a>

    <div class="container">
        <a href="inventory.php" class="choice-card inventory-card">
            <div>Stocks left<br>or<br>Items sold</div>
        </a>

        <a href="transaction.php" class="choice-card transaction-card">
            <div>Transaction</div>
        </a>

        <a href="sales_query.php" class="choice-card sales-card">
            <div>Sales Query / POS Report</div>
        </a>
    </div>
</body>
</html>
