<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'connection.php';

// Initialize variables
$reservation = null;
$message = '';

// Fetch reservation details
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['reservationId'])) {
    $reservationId = $_GET['reservationId'];
    $sql = "SELECT * FROM table_reservation WHERE table_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
    } else {
        $message = "Reservation not found.";
    }
    $stmt->close();
}

// Update reservation details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reservationId'])) {
    $reservationId = $_POST['reservationId'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $contactno = $_POST['contactno'];
    $bookingdate = $_POST['bookingdate'];
    $bookingtime = $_POST['bookingtime'];
    $numberofadults = $_POST['numberofadults'];
    $numberofchildrens = $_POST['numberofchildrens'];
    $status = $_POST['status'];

    $sql = "UPDATE table_reservation SET fullname=?, email=?, contactno=?, bookingdate=?, bookingtime=?, numberofadults=?, numberofchildrens=?, status=? WHERE table_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssisi", $fullname, $email, $contactno, $bookingdate, $bookingtime, $numberofadults, $numberofchildrens, $status, $reservationId);

    if ($stmt->execute()) {
        $message = "Reservation updated successfully.";
    } else {
        $message = "Failed to update reservation.";
    }
    $stmt->close();

    // Fetch updated reservation details
    $sql = "SELECT * FROM table_reservation WHERE table_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
    } else {
        $message = "Reservation not found.";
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
    <title>Update Reservation</title>
    <style>
        label {
            display: block;
            margin-top: 10px;
        }
        body {
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
        }
        input[type="text"], input[type="email"], input[type="date"], input[type="time"], input[type="number"], select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Reservation</h1>
        <?php if (!empty($message)): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if ($reservation): ?>
            <form method="post">
                <input type="hidden" name="reservationId" value="<?php echo htmlspecialchars($reservation['table_id']); ?>">
                
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($reservation['fullname']); ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($reservation['email']); ?>" required>

                <label for="contactno">Contact No:</label>
                <input type="text" id="contactno" name="contactno" value="<?php echo htmlspecialchars($reservation['contactno']); ?>" required>

                <label for="bookingdate">Booking Date:</label>
                <input type="date" id="bookingdate" name="bookingdate" value="<?php echo htmlspecialchars($reservation['bookingdate']); ?>" required>

                <label for="bookingtime">Booking Time:</label>
                <input type="time" id="bookingtime" name="bookingtime" value="<?php echo htmlspecialchars($reservation['bookingtime']); ?>" required>

                <label for="numberofadults">Number of Adults:</label>
                <input type="number" id="numberofadults" name="numberofadults" value="<?php echo htmlspecialchars($reservation['numberofadults']); ?>" required>

                <label for="numberofchildrens">Number of Children:</label>
                <input type="number" id="numberofchildrens" name="numberofchildrens" value="<?php echo htmlspecialchars($reservation['numberofchildrens']); ?>" required>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Pending" <?php if ($reservation['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Confirmed" <?php if ($reservation['status'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                    <option value="Cancelled" <?php if ($reservation['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>

                <button type="submit">Update Reservation</button>
                <a href="ManageReservations.php">Back</a>
            </form>
        <?php else: ?>
            <p>Reservation not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
