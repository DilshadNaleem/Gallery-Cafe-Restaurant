<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'connection.php';

// Function to fetch all reservations
function getReservations($conn) {
    $sql = "SELECT * FROM table_reservation";
    $result = $conn->query($sql);
    $reservations = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }
    return $reservations;
}

// Function to update reservation status
function updateReservationStatus($conn, $reservationId, $status) {
    $sql = "UPDATE table_reservation SET status=? WHERE table_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $reservationId);
    return $stmt->execute();
}

// Function to delete a reservation by ID
function deleteReservation($conn, $reservationId) {
    $sql = "DELETE FROM table_reservation WHERE table_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reservationId);
    return $stmt->execute();
}

// Check if an action is requested (delete, update, cancel, confirm)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $reservationId = $_POST['reservationId'];

        if ($action == 'delete') {
            if (deleteReservation($conn, $reservationId)) {
                echo "Reservation deleted successfully.";
            } else {
                echo "Failed to delete reservation.";
            }
        } elseif (in_array($action, ['update', 'cancel', 'confirm'])) {
            if (updateReservationStatus($conn, $reservationId, $action)) {
                echo "Reservation $action successfully.";
            } else {
                echo "Failed to $action reservation.";
            }
        }
    }
}

// Fetch all reservations
$reservations = getReservations($conn);

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservations</title>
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
            gap: 10px; /* Added spacing between buttons */
        }
        .action-buttons form {
            margin: 0; /* Removed margin to use gap for spacing */
        }
        .action-buttons form button,
        .action-buttons a button {
            padding: 6px 12px;
            background-color: #007bff;
           
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .action-buttons form button:hover,
        .action-buttons a button:hover {
            background-color: #0056b3;
        }
        .action-buttons a {
            text-decoration: none;
        }

        /* General body styling */
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f4f4f4;
}

/* Heading styling */
h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

th, td {
    border: 1px solid #dddddd;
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

/* Action buttons styling */
.action-buttons {
    display: flex;
    gap: 10px; /* Space between buttons */
}

.action-buttons form {
    margin: 0;
}

.action-buttons button {
    padding: 8px 12px;
    
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}



/* Specific button color based on action */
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

button[name="action"][value="delete"] {
    background-color: #dc3545;
}

button[name="action"][value="delete"]:hover {
    background-color: #c82333;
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
    <h1>Manage Reservations</h1>
    <table>
        <thead>
            <tr>
                <th>Table ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Contact No</th>
                <th>Booking Date</th>
                <th>Booking Time</th>
                <th>Number of Adults</th>
                <th>Number of Children</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reservation['table_id']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['email']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['contactno']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['bookingdate']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['bookingtime']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['numberofadults']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['numberofchildrens']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                    <td class="action-buttons">
                        <a href="table_update.php?reservationId=<?php echo htmlspecialchars($reservation['table_id']); ?>">
                            <button type="button">Update</button>
                        </a>
                        <form method="post" action="" onsubmit="return confirm('Are you sure you want to cancel this reservation?');" style="display:inline;">
                            <input type="hidden" name="reservationId" value="<?php echo htmlspecialchars($reservation['table_id']); ?>">
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit">Cancel</button>
                        </form>
                        <form method="post" action="" onsubmit="return confirm('Are you sure you want to confirm this reservation?');" style="display:inline;">
                            <input type="hidden" name="reservationId" value="<?php echo htmlspecialchars($reservation['table_id']); ?>">
                            <input type="hidden" name="action" value="confirm">
                            <button type="submit">Confirm</button>
                        </form>
                        <form method="post" action="" onsubmit="return confirm('Are you sure you want to delete this reservation?');" style="display:inline;">
                            <input type="hidden" name="reservationId" value="<?php echo htmlspecialchars($reservation['table_id']); ?>">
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
