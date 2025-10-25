<?php 
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $contactno = $_POST['contactno'];
    $bookingdate = $_POST['bdate'];
    $bookingtime = $_POST['btime'];
    $numberofadults = $_POST['adult'];
    $numberofchildrens = $_POST['children'];

    // Validate input
    if (empty($fullname) || empty($email) || empty($contactno) || empty($bookingdate) || empty($bookingtime) || $numberofadults <= 0) {
        echo "Please fill in all required fields and ensure the number of adults is at least 1.";
        exit();
    }

    // Check if email is valid
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }

    // Check if email already exists
    $checkEmail = "SELECT email FROM table_reservation WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit();
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Email already exists. Please use a different email.";
    } else {
        // Insert new reservation
        $insertSql = "INSERT INTO table_reservation (fullname, email, contactno, bookingdate, bookingtime, numberofadults, numberofchildrens)
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        if ($stmt === false) {
            echo "Error preparing statement: " . $conn->error;
            exit();
        }
        $stmt->bind_param("ssssssi", $fullname, $email, $contactno, $bookingdate, $bookingtime, $numberofadults, $numberofchildrens);

        if ($stmt->execute()) {
            echo "Table Reservation added successfully.";
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
