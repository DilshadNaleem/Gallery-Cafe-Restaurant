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

// Function to delete a reservation by ID
function deleteReservation($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "DELETE FROM table_reservation WHERE table_id = '$id'";
    return $conn->query($sql);
}

// Function to update reservation status
function updateReservationStatus($conn, $id, $status) {
    $id = mysqli_real_escape_string($conn, $id);
    $status = mysqli_real_escape_string($conn, $status);
    $sql = "UPDATE table_reservation SET status = '$status' WHERE table_id = '$id'";
    return $conn->query($sql);
}

// Check for POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $id = $_POST['table_id'];

        if ($action == 'delete') {
            if (deleteReservation($conn, $id)) {
                $message = "Reservation deleted successfully.";
            } else {
                $message = "Failed to delete reservation.";
            }
        } elseif ($action == 'cancel') {
            if (updateReservationStatus($conn, $id, 'Cancelled')) {
                $message = "Reservation cancelled successfully.";
            } else {
                $message = "Failed to cancel reservation.";
            }
        } elseif ($action == 'confirm') {
            if (updateReservationStatus($conn, $id, 'Confirmed')) {
                $message = "Reservation confirmed successfully.";
            } else {
                $message = "Failed to confirm reservation.";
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
        .action-buttons form {
            display: inline-block;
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
        .message {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Manage Reservations</h1>
    <?php if (isset($message)) { echo "<p class='message'>$message</p>"; } ?>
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
                    <td><?php echo $reservation['table_id']; ?></td>
                    <td><?php echo $reservation['fullname']; ?></td>
                    <td><?php echo $reservation['email']; ?></td>
                    <td><?php echo $reservation['contactno']; ?></td>
                    <td><?php echo $reservation['bookingdate']; ?></td>
                    <td><?php echo $reservation['bookingtime']; ?></td>
                    <td><?php echo $reservation['numberofadults']; ?></td>
                    <td><?php echo $reservation['numberofchildrens']; ?></td>
                    <td><?php echo $reservation['status']; ?></td>
                    <td class="action-buttons">

                    <a href="table_update.php?reservationId=<?php echo $reservation['table_id']; ?>" class="edit-button">Edit</a>
                        <form method="post">
                            <input type="hidden" name="table_id" value="<?php echo $reservation['table_id']; ?>">
                            <input type="hidden" name="action" value="edit">
                            <button type="submit">Edit</button>
                        </form>
                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this reservation?');">
                            <input type="hidden" name="table_id" value="<?php echo $reservation['table_id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit">Delete</button>
                        </form>
                        <?php if ($reservation['status'] != 'Cancelled' && $reservation['status'] != 'Confirmed'): ?>
                            <form method="post" onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                <input type="hidden" name="table_id" value="<?php echo $reservation['table_id']; ?>">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit">Cancel</button>
                            </form>
                            <form method="post" onsubmit="return confirm('Are you sure you want to confirm this reservation?');">
                                <input type="hidden" name="table_id" value="<?php echo $reservation['table_id']; ?>">
                                <input type="hidden" name="action" value="confirm">
                                <button type="submit">Confirm</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
