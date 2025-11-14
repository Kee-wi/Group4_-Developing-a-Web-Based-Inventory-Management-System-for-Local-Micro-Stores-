<?php
include 'db_connect.php';

$result = $conn->query("SELECT t.id, t.total, t.payment, t.change_amount, t.date, u.email FROM transactions t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.id DESC LIMIT 5");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - Total: " . $row['total'] . " - Email: " . ($row['email'] ?: 'No email') . "<br>";
    }
} else {
    echo "No transactions found.";
}
?>