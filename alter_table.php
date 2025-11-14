<?php
include 'db_connect.php';

$sql = "ALTER TABLE transactions ADD COLUMN user_id INT NOT NULL DEFAULT 0 AFTER id";
if ($conn->query($sql) === TRUE) {
    echo "Column user_id added successfully to transactions table.";
} else {
    echo "Error adding column: " . $conn->error;
}

$conn->close();
?>
