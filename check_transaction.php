<?php
include 'db_connect.php';

$stmt = $conn->prepare('SELECT * FROM transactions WHERE id = 17');
$stmt->execute();
$result = $stmt->get_result();
$transaction = $result->fetch_assoc();
print_r($transaction);
$stmt->close();

$stmt = $conn->prepare('SELECT * FROM transaction_items WHERE transaction_id = 17');
$stmt->execute();
$result = $stmt->get_result();
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}
print_r($items);
$stmt->close();

$conn->close();
?>
