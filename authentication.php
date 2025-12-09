<?php
session_start();
include 'Database.php';
include 'User.php';

if (isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // Sanitize inputs
    $matric = $db->real_escape_string($_POST['matric']);
    $password = $_POST['password']; // Password is not escaped here as it will be verified un-escaped

    // Validate inputs
    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        // Check if user exists and verify password
        if ($userDetails && password_verify($password, $userDetails['password'])) {
            // Login Successful: Set session variables (Q9) and redirect to read.php
            $_SESSION['matric'] = $userDetails['matric'];
            $_SESSION['name'] = $userDetails['name'];
            $_SESSION['role'] = $userDetails['role'];

            // Close connection before redirecting
            $db->close();
            header('Location: read.php');
            exit();

        } else {
            // Login Failed: Set error message (Figure 6) and redirect back to login
            $_SESSION['error_message'] = 'Invalid username or password, try login again.';
            
            // Close connection before redirecting
            $db->close();
            header('Location: login.php');
            exit();
        }
    } else {
        // Handle case where fields are empty
        $_SESSION['error_message'] = 'Please fill in all required fields.';
        $db->close();
        header('Location: login.php');
        exit();
    }
} else {
    // If accessed directly without POST data
    header('Location: login.php');
    exit();
}