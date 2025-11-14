<?php
// Test script for transactions_crud.php create action
include 'db_connect.php';

// Simulate POST data
$_POST = [
    'action' => 'create',
    'total' => 50.00,
    'payment' => 60.00,
    'change' => 10.00,
    'items' => json_encode([
        ['id' => 1, 'quantity' => 2, 'price' => 25.00]
    ])
];

// Simulate session
session_start();
$_SESSION['user_id'] = 1; // Assume user ID 1 exists

// Include the crud file
include 'transactions_crud.php';
?>
