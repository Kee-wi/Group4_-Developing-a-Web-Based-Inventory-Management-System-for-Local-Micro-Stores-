<?php
$servername = "localhost";
$username   = "root";        // default XAMPP username
$password   = "";            // default XAMPP password (empty)
$dbname     = "db_register"; // ✅ match phpMyAdmin database

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");

// Select the database
$conn->select_db($dbname);
?>
