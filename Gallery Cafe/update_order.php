<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $customername = $_POST['customername'] ?? '';
    $email = $_POST['email'] ?? '';
    $contactnumber = $_POST['contactnumber'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $foodtype = $_POST['foodtype'] ?? '';
    $foodname = $_POST['foodname'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $status = $_POST['status'] ?? '';

    if (isset($_POST['submit'])) {
        $updateSQL = "UPDATE preorder SET customername = ?, email = ?, contactnumber = ?, quantity = ?, foodtype = ?, foodname = ?, date = ?, time = ?, status = ? WHERE order_id = ?";
        $stmt = $conn->prepare($updateSQL);
        $stmt->bind_param("sssssssssi", $customername, $email, $contactnumber, $quantity, $foodtype, $foodname, $date, $time, $status, $order_id);

        if ($stmt->execute()) {
            echo "Order updated successfully!";
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
        $stmt->close();
        header("Location: ManagePreOrder.php"); // Redirect to avoid form resubmission
        exit();
    } else {
        $sql = "SELECT * FROM preorder WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();
    }
} else {
    header("Location: ManagePreOrder.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Order</title>

    <style>
/* styles.css */

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #8e99f3, #5c6bc0);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

h1 {
    color: #333;
}

form {
    background-color: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 300px;
}

label {
    display: block;
    margin-top: 10px;
    color: #555;
}

input[type="text"],
input[type="email"],
input[type="number"],
input[type="date"],
input[type="time"],
input[type="password"] {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

button[type="submit"] {
    background-color: #4CAF50;
    color: white;
    padding: 10px;
    margin-top: 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

a {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #4CAF50;
}

a:hover {
    color: #45a049;
}

    </style>

</head>
<body>
    
    <form method="post" action="">
    <h1>Update Order</h1>
        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
        <label>Customer Name:</label><input type="text" name="customername" value="<?php echo $order['customername']; ?>"><br>
        <label>Email:</label><input type="email" name="email" value="<?php echo $order['email']; ?>"><br>
        <label>Contact Number:</label><input type="text" name="contactnumber" value="<?php echo $order['contactnumber']; ?>"><br>
        <label>Quantity:</label><input type="number" name="quantity" value="<?php echo $order['quantity']; ?>"><br>
        <label>Food Type:</label><input type="text" name="foodtype" value="<?php echo $order['foodtype']; ?>"><br>
        <label>Food Name:</label><input type="text" name="foodname" value="<?php echo $order['foodname']; ?>"><br>
        <label>Date:</label><input type="date" name="date" value="<?php echo $order['date']; ?>"><br>
        <label>Time:</label><input type="time" name="time" value="<?php echo $order['time']; ?>"><br>
        <label>Status:</label><input type="text" name="status" value="<?php echo $order['status']; ?>"><br>
        <button type="submit" name="submit">Update</button>
        <a href="ManagePreOrder.php">Back to Orders</a>
    </form>
   
</body>
</html>
