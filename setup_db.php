<?php
include 'db_connect.php';

// Read the SQL file
$sql = file_get_contents('create_tables.sql');

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
foreach ($statements as $statement) {
    if (!empty($statement)) {
        if ($conn->query($statement) === TRUE) {
            echo "Executed: " . substr($statement, 0, 50) . "...\n";
        } else {
            echo "Error executing: " . $conn->error . "\n";
        }
    }
}

echo "Database setup complete.\n";
$conn->close();
?>
