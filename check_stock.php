<?php
include 'db_connect.php';

$stmt = $conn->prepare('SELECT quantity FROM products WHERE id = 1');
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
echo 'Product 1 quantity: ' . $row['quantity'];
$stmt->close();

$conn->close();
?>
