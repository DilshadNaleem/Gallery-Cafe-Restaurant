<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'connection.php';

// Function to fetch all users
function getUsers($conn) {
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
    $users = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    return $users;
}

// Function to delete a user by ID
function deleteUser($conn, $userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $sql = "DELETE FROM users WHERE id = '$userId'";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Check if an action is requested (delete user)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $userIdToDelete = $_POST['userId'];
        if (deleteUser($conn, $userIdToDelete)) {
            echo json_encode(array('status' => 'success', 'message' => 'User deleted successfully.'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Failed to delete user.'));
        }
        exit;
    }
}

// Fetch all users
$users = getUsers($conn);

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="styles.css"> <!-- Replace with your CSS file -->


    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
        }
        

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        /* Form and button styles */
        form {
            margin: 0;
            padding: 0;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #c82333;
        }

        /* Responsive styles */
        @media (max-width: 600px) {
            table {
                font-size: 14px;
            }
        }


        /*nav */

        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

html{
    scroll-behavior: smooth;
}

section{
    width: 100%;
    height: 100vh;
}

section nav{
    display: flex;
    justify-content: space-around;
    align-items: center;
    right: 0;
    left: 0;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 1000;
}

section nav .logo img{
    width: 100px;
    cursor: pointer;
    margin: 7px 0;
}

section nav ul{
    list-style: none;
}

section nav ul li{
    display: inline-block;
    margin: 0 15px;
}

section nav ul li a{
    text-decoration: none;
    color: #000;
    font-weight: 500;
    font-size: 17px;
    transition: 0.1s;
}

section nav ul li a::after{
    content: '';
    width: 0;
    height: 2px;
    background: #fac031;
    display: block;
    transition: 0.2s linear;
}

section nav ul li a:hover::after{
    width: 100%;
}

section nav ul li a:hover{
    color: #fac031;
}

section nav .icon i{
    font-size: 18px;
    color: #000;
    margin: 0 5px;
    cursor: pointer;
    transition: 0.3s;
}

section nav .icon i:hover{
    color: #fac031;
}

nav {
    display: none;
    opacity: 0;
    transition: opacity 0.5s ease, display 0s 0.5s;
}

#trigger-area:hover + nav,
nav:hover {
    display: flex;
    opacity: 1;
    transition: opacity 0.5s ease, display 0s;
}

#trigger-area {
    height: 50px;
    background: transparent;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1;
}

section.content {
    padding-top: 60px; 
}

.search{
    width: max-content;
    display: flex;
    padding: 14px;
    border-radius: 20px;
    background-color: #fac031;
    transition: box-shadow 0.25s;
}

.search:focus-within{
    background: #fac031;
}

.search-input{
    font-size: 16px;
    font-family: 'Lexend',sans-serif;
    color: #333333;
    margin-left: 14px;
    outline: none;
    border: none;
    background: transparent;
    width: 300px;
}

.search

.search-input::placeholder,
.search-icon {
    color: rgba(0,0,0,0.5);
}

</style>

</head>
<body>

<section id="Home">
        <div id="trigger-area"></div>
                <nav>
                    <div class="logo">
                        <img src="image/logo.png">
                    </div>
        
                    <ul>
                        <li><a href="AdminPage.html">Home</a></li>
                        <li><a href="searchcustomer.php">Search Customers</a></li>
                        <li><a href="ManageStaff.php">Manage Staff</a></li>
                        <li><a href="ManageParking.php">Manage Parking</a></li>
                        <li><a href="ManagePreOrder.php">Manage Order</a></li>
                        <li><a href="ManageItem.php">Manage Item</a></li>
                        <li> <a href="AdminLogin.html">Logout</a></li>
                        
                    </ul>
        
                   
                </nav>

                



                
   <h1>Manage Users</h1>

<!-- Display users -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Actions</th> <!-- New column header for actions -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['firstname']; ?></td>
                <td><?php echo $user['lastname']; ?></td>
                <td><?php echo $user['gender']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td>
                    
                    <form method="post" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="userId" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html> 
