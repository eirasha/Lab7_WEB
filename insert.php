<?php
session_start();
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    // Create an instance of the User class
    $user = new User($db);

    // Register the user using POST data (Q3, Q4)
    $result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

    // Close the connection
    $db->close();

    // Check result and set success message
    if ($result === true) {
        $_SESSION['success_message'] = "New record created successfully (Matric: " . htmlspecialchars($_POST['matric']) . ")";
    } else {
        $_SESSION['success_message'] = "Error creating record: " . $result;
    }
    
    // Redirect back to the registration form
    header('Location: register_form.php');
    exit();
} else {
    // If accessed directly without POST data
    header('Location: register_form.php');
    exit();
}