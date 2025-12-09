<?php
session_start();
// Q9: Session Check
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

// 1. Create connection and User instance (Q5 Logic)
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// 2. Fetch all users from the database
$result = $user->getUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>User List (Figure 4)</h2>
    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['matric']); ?> | <a href="logout.php">Logout</a></p>
    
    <table border="1">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th> <th colspan="2">Action</th> </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            // 3. Loop through data and display
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["role"]); ?></td>
                    
                    <td><a href="update_form.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a></td>
                    <td><a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" 
                        onclick="return confirm('Are you sure you want to delete this user?');">Delete</a></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5'>No users found. Please register users first.</td></tr>";
        }
        // Close connection
        $db->close();
        ?>
    </table>
</body>
</html>