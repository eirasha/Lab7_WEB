<?php
session_start();
// Q9: Session check. If not logged in, redirect to login.
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the data from the POST request
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $result = $user->updateUser($matric, $name, $role);

    // Close the connection
    $db->close();
    
    // Redirect back to the display page after updating
    header("Location: read.php");
    exit();
}
// If accessed directly without POST data
header("Location: read.php");
exit();