<?php
// login_process.php - Handles user authentication (Task 12: Authentication)
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username_or_email = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $input_password = $_POST['password'];

    // Query the database to fetch user by email or name (assuming 'username' input could be either)
    $stmt = $pdo->prepare("SELECT password FROM users WHERE email_id = ? OR name = ?");
    $stmt->execute([$username_or_email, $username_or_email]);
    $user = $stmt->fetch();

    if ($user && password_verify($input_password, $user['password'])) {
        // Authentication successful
        echo "Login Successful! Welcome, " . htmlspecialchars($username_or_email) . ". Redirecting to Home Page...";
        // In a real application, you would start a session here
        header("Refresh: 3; url=index.html");
    } else {
        // Authentication failed
        echo "Login Failed. Invalid username/email or password.";
        header("Refresh: 5; url=login_page.html");
    }
} else {
    header('Location: login_page.html'); // Redirect if accessed directly
}
?>