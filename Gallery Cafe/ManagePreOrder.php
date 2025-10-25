<?php
include 'connection.php';

// Handle actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $order_id = $_POST['order_id'];

    if ($action == 'delete') {
        $sql = "DELETE FROM preorder WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action == 'cancel') {
        $sql = "UPDATE preorder SET status = 'Canceled' WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action == 'confirm') {
        $sql = "UPDATE preorder SET status = 'Confirmed' WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
    }
   
        header("Location: ManagePreOrder.php");
    exit();
}

// Fetch preorder data
$sql = "SELECT * FROM preorder";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* General styles */
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: linear-gradient(135deg, #8e99f3, #5c6bc0);
}

h1 {
    color: #333;
    text-align: center;
    margin-bottom: 20px;
}

/* Table styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

th {
    background-color: #007bff;
    color: #fff;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

/* Button styles */
button {
    padding: 8px 12px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin: 2px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

form {
    display: inline;
}

form button {
    padding: 8px 12px;
    background-color: #dc3545;
    margin: 0 4px;
}

form button:hover {
    background-color: #c82333;
}

/* Button for different actions */
button[name="action"][value="cancel"] {
    background-color: #ffc107;
}

button[name="action"][value="cancel"]:hover {
    background-color: #e0a800;
}

button[name="action"][value="confirm"] {
    background-color: #28a745;
}

button[name="action"][value="confirm"]:hover {
    background-color: #218838;
}

button[name="action"][value="update"] {
    background-color: #17a2b8;
}

button[name="action"][value="update"]:hover {
    background-color: #138496;
}

    </style>
</head>
<body>
    <h1>View and Manage Preorders</h1>
    <table >
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Contact Number</th>
                <th>Quantity</th>
                <th>Food Type</th>
                <th>Food Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) : ?>
                <?php while($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $row['order_id']; ?></td>
                        <td><?php echo $row['customername']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['contactnumber']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['foodtype']; ?></td>
                        <td><?php echo $row['foodname']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['time']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <form method="post" action="update_order.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to Update this reservation?');">
                                <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                <button type="submit" name="action" value="update">Update</button>
                            </form>
                            <form method="post" action="" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                <button type="submit" name="action" value="delete">Delete</button>
                                <button type="submit" name="action" value="cancel">Cancel</button>
                                <button type="submit" name="action" value="confirm">Confirm</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="11">No orders found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

<?php $conn->close(); ?>
