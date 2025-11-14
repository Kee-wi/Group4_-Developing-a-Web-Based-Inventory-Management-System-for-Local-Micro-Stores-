<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize inputs
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate required fields
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and password are required.";
        header("Location: index.php");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: index.php");
        exit();
    }

    //Select database
    if (!$conn->select_db("db_register")){
        $_SESSION['error'] = "Could not open the db_register database";
         header("Location: index.php");
    }

    // Check if email exists
    $stmt = $conn->prepare("SELECT id, fullName, email, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            // Set session data
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['fullName'] = $row['fullName'];

            $stmt->close();
            $conn->close();

            // Redirect to main dashboard
            header("Location: choose.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect email or password.";
        }
    } else {
        $_SESSION['error'] = "Incorrect email or password.";
    }

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: index.php");
    exit();
}
?>
