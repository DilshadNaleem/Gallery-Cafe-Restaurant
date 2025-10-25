<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'connection.php';

// Initialize variables
$staffId = $_GET['id'] ?? null;
$updateSuccess = false;

// Fetch staff member details by ID
if ($staffId) {
    $staffId = mysqli_real_escape_string($conn, $staffId);
    $sql = "SELECT * FROM staffregister WHERE staff_id = '$staffId'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $staff = $result->fetch_assoc();
    } else {
        // Handle case where staff member with given ID is not found
        echo "Staff member not found.";
        exit();
    }
} else {
    // Handle case where ID is not provided in URL
    echo "Invalid request.";
    exit();
}

// Handle form submission for updating staff member
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staffId = $_POST['staff_id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];

    // Update the staff member details in the database
    $sql = "UPDATE staffregister SET firstname = ?, lastname = ?, gender = ?, DOB = ?, email = ? WHERE staff_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("sssssi", $firstname, $lastname, $gender, $dob, $email, $staffId);
    if ($stmt->execute()) {
        $updateSuccess = true;
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff Member</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Staff Member</h2>
        <?php if ($updateSuccess): ?>
            <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 10px;">
                Staff member details updated successfully.
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="staff_id" value="<?php echo $staff['staff_id']; ?>">
            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname" value="<?php echo $staff['firstname']; ?>" required>
            
            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname" value="<?php echo $staff['lastname']; ?>" required>
            
            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male" <?php if ($staff['gender'] === 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($staff['gender'] === 'Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if ($staff['gender'] === 'Other') echo 'selected'; ?>>Other</option>
            </select>
            
            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" value="<?php echo $staff['DOB']; ?>" required> <br>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $staff['email']; ?>" required>
            
            <input type="submit" value="Update Staff Member">

            <a href="ManageStaff.php">Back</a>
        </form>
    </div>
</body>
</html>
