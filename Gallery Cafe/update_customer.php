<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Collect and sanitize input data
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Update query
    $sql = "UPDATE users SET firstname='$firstname', lastname='$lastname', gender='$gender', date='$date', email='$email' WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "Record updated successfully. <a href='search_customer.php'>Back to Search</a>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
    exit();
}

// Retrieve current details for the given customer ID
$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT id, firstname, lastname, gender, date, email FROM users WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
} else {
    echo "Customer not found.";
    mysqli_close($conn);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input, select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
            outline: none;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: -8px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Customer</h1>
        <form method="post" action="update_customer.php">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="text" name="firstname" placeholder="First Name" value="<?php echo htmlspecialchars($row['firstname']); ?>" required>
            <input type="text" name="lastname" placeholder="Last Name" value="<?php echo htmlspecialchars($row['lastname']); ?>" required>
            <select name="gender" required>
                <option value="" disabled>Select Gender</option>
                <option value="male" <?php echo $row['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                <option value="female" <?php echo $row['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
            </select>
            <input type="date" name="date" value="<?php echo htmlspecialchars($row['date']); ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            <button type="submit" name="update">Update</button>
        </form>
        <p><a href="searchcustomer.php">Back to Search</a></p>
    </div>
</body>
</html>
