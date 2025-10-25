<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'connection.php';

// Function to fetch all staff members
function getStaffMembers($conn) {
    $sql = "SELECT * FROM staffregister";
    $result = $conn->query($sql);
    $staffMembers = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $staffMembers[] = $row;
        }
    }
    return $staffMembers;
}

// Function to delete a staff member by email
function deleteStaffMember($conn, $email) {
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "DELETE FROM staffregister WHERE email = '$email'";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Check if an action is requested (delete or edit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'delete') {
            $staffEmailToDelete = $_POST['staffId'];
            if (deleteStaffMember($conn, $staffEmailToDelete)) {
                echo json_encode(array('status' => 'success', 'message' => 'Staff member deleted successfully.'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Failed to delete staff member.'));
            }
        } elseif ($action == 'edit') {
            $staffIdToEdit = $_POST['staffId'];
            // Redirect to edit page passing staff ID
            header("Location: edit_staff.php?id=$staffIdToEdit");
            exit();
        }
    }
}

// Fetch all staff members
$staffMembers = getStaffMembers($conn);

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Staff Members</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        body {
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .action-buttons {
            display: flex;
        }
        .action-buttons form {
            margin-right: 10px;
        }
        .action-buttons form button {
            padding: 6px 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .action-buttons form button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Manage Staff Members</h1> <a href="StaffRegister.html">Add Staff</a>
    <table>
        <thead>
            <tr>
                <th>Staff ID </th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($staffMembers as $staff): ?>
                <tr>
                    <td><?php echo $staff['staff_id']; ?></td>
                    <td><?php echo $staff['firstname']; ?></td>
                    <td><?php echo $staff['lastname']; ?></td>
                    <td><?php echo $staff['gender']; ?></td>
                    <td><?php echo $staff['DOB']; ?></td>
                    <td><?php echo $staff['email']; ?></td>
                    <td class="action-buttons">
                        <form method="post">
                            <input type="hidden" name="staffId" value="<?php echo $staff['staff_id']; ?>">
                            <input type="hidden" name="action" value="edit">
                            <button type="submit">Edit</button>
                        </form>
                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                            <input type="hidden" name="staffId" value="<?php echo $staff['email']; ?>">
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
