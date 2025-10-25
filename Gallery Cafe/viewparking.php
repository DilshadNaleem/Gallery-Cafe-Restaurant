
<?php
include 'connection.php';


// Function to fetch all parking bookings
function getParkingBookings($conn) {
    $sql = "SELECT * FROM parking_bookings";
    $result = $conn->query($sql);
    $bookings = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
    }
    return $bookings;
}



// Fetch all parking bookings
$bookings = getParkingBookings($conn);

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Parking Bookings</title>
    <style>
       
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: linear-gradient(135deg, #8e99f3, #5c6bc0);
    }
    h1 {
        text-align: center;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    th, td {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 12px;
    }
    th {
        background-color: #f2f2f2;
        color: #333;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    .action-buttons form,
    .action-buttons a {
        margin: 0;
    }
    .action-buttons button {
        padding: 8px 16px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .action-buttons button:hover {
        background-color: #0056b3;
    }
    .action-buttons a {
        text-decoration: none;
    }
    .action-buttons .delete-button {
        background-color: #dc3545;
    }
    .action-buttons .delete-button:hover {
        background-color: #c82333;
    }
    .no-bookings {
        text-align: center;
        font-style: italic;
        color: #777;
    }
</style>

    </style>
</head>
<body>
    <h1>View Parking Bookings</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Date</th>
                <th>Duration (hours)</th>
                <th>Slot</th>
                <th>Car Number</th>
                
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['parking_id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['customername']); ?></td>
                        <td><?php echo htmlspecialchars($booking['date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['duration']); ?></td>
                        <td><?php echo htmlspecialchars($booking['slot']); ?></td>
                        <td><?php echo htmlspecialchars($booking['car_no']); ?></td>
                        
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No bookings found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>










