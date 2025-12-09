<?php
session_start();
// Q9: Session check. If not logged in, redirect to login.
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

// Get matric from URL parameter
$target_matric = isset($_GET['matric']) ? $_GET['matric'] : null;

if (!$target_matric) {
    die("Error: No user specified for update.");
}

// Create connection and User instance
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Fetch user data
$user_data = $user->getUser($target_matric);

// Close connection
$db->close();

if (!$user_data) {
    die("Error: User with matric " . htmlspecialchars($target_matric) . " not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
</head>
<body>
    <h2>Update User (Figure 8)</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="matric" value="<?php echo htmlspecialchars($user_data['matric']); ?>">

        Matric: <input type="text" value="<?php echo htmlspecialchars($user_data['matric']); ?>" disabled><br><br>
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($user_data['name']); ?>" required><br><br>
        Access Level: 
        <select name="role" required>
            <option value="student" <?php if ($user_data['role'] == 'student') echo 'selected'; ?>>student</option>
            <option value="lecturer" <?php if ($user_data['role'] == 'lecturer') echo 'selected'; ?>>lecturer</option>
        </select><br><br>
        
        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>