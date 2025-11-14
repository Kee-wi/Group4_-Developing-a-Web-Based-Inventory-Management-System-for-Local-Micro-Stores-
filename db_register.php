<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $gender = trim($_POST['gender']);

    // Validate required fields
    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword) || empty($gender)) {
        die("Error: All fields are required. <a href='register.php'>Try again</a>");
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format. <a href='register.php'>Try again</a>");
    }

    // Check password match
    if ($password !== $confirmPassword) {
        die("Error: Passwords do not match. <a href='register.php'>Try again</a>");
    }

    // Check password length
    if (strlen($password) < 8) {
        die("Error: Password must be at least 8 characters long. <a href='register.php'>Try again</a>");
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check for duplicate email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $stmt->close();
        $conn->close();
        die("Error: Email already exists. <a href='index.php'>Login here</a>");
    }
    $stmt->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (fullName, email, password, gender) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullName, $email, $hashedPassword, $gender);

    if ($stmt->execute()) {
        echo "Registration successful! <a href='index.php'>Login here</a>";
    } else {
        echo "Error: Registration failed. Please try again. <a href='register.php'>Go back</a>";
    }

    $stmt->close();
    $conn->close();
    exit();
}

$conn->close();
?>
