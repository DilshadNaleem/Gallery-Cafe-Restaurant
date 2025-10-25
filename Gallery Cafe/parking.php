<?php
include 'connection.php';

// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $customername = sanitizeInput($_POST['customername']);
    $date = sanitizeInput($_POST['date']);
    $duration = sanitizeInput($_POST['duration']);
    $selectedSlot = sanitizeInput($_POST['slot']);
    $carNo = sanitizeInput($_POST['carNo']);

    // Check if any required field is empty
    if (empty($customername) || empty($date) || empty($duration) || empty($selectedSlot) || empty($carNo)) {
        echo "<script>alert('Error: Please fill in all the required fields.');</script>";
    } else {
        // Check the availability of the selected slot
        $query = "SELECT * FROM parking_bookings WHERE slot = ? AND date = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "is", $selectedSlot, $date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {
            // Slot is available, insert into the database
            $sql = "INSERT INTO parking_bookings (customername, date, duration, slot, car_no) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $customername, $date, $duration, $selectedSlot, $carNo);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Booking successful! Parking booked for $duration hours on $date.');</script>";
                header("Location: successful.html");
                exit();
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            // Slot is not available
            echo "<script>alert('Error: Slot $selectedSlot is already booked for $duration hours on $date. Try another slot.');</script>";
        }

        mysqli_stmt_close($stmt);
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    echo "Form not submitted.";
}
?>
