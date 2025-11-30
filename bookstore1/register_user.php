<?php
// register_user.php - Handles registration form submission (Task 12)
require 'db_config.php'; // <-- Semicolon ensures no Parse Error

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Collect and sanitize user input
    // The keys below MUST match the 'name' attributes in registration_page.html
    $name = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING);
    $password_raw = $_POST['password'] ?? '';
    $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);
    
    // RENAME VARIABLES to better reflect the database column names for clarity
    $email_id = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL); 
    $phone_number = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING);
    
    // Simple check to prevent empty data submission
    if (empty($name) || empty($password_raw) || empty($email_id) || empty($phone_number)) {
        die("Error: Name, Password, Email, and Phone must be filled.");
    }

    try {
        // 2. Prepare and execute the SQL insertion statement
        // The column names (email_id, phone_number) MUST match the database exactly.
        $stmt = $pdo->prepare("INSERT INTO users (name, password, email_id, phone_number) VALUES (?, ?, ?, ?)");
        
        // The execute array must match the order of the placeholders '?' in the prepare statement.
        $stmt->execute([$name, $password_hashed, $email_id, $phone_number]);

        // 3. Success Feedback and Redirection
        echo "Registration successful! Redirecting to login page in 3 seconds...";
        header("Refresh: 3; url=login_page.html");
        
    } catch (PDOException $e) {
        // Handle common errors like duplicate entries (e.g., if email_id or phone_number is unique)
        if ($e->getCode() == 23000) {
            echo "Error: Email or Phone Number is already registered. Please try logging in or use a different credential.";
        } else {
            echo "Database Error: An unexpected error occurred. Please check server logs.";
            // If you need full error details for debugging (DO NOT leave this in production):
            // echo "Full Error: " . $e->getMessage();
        }
    }
} else {
    // Redirect if the script is accessed directly without POST data
    header('Location: registration_page.html');
}
?>