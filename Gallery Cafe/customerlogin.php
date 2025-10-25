<?php
error_reporting(E_ALL);
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? $_POST['email'] : "";
    $password = isset($_POST['password']) ? $_POST['password'] : "";

    // Basic input validation
    if (!empty($email) && !empty($password)) {
        $email = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

           
                
                // Successful login
                $alertMessage = "Successfully logged in. Welcome to Gallery View!";
                echo "<script type='text/javascript'>alert('$alertMessage');</script>";
                header("Location: registeredcustomer.html");
                exit(); // Ensure no further code is executed after redirect
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    } else {
        $error_message = "Please enter both email and password.";
    }

    if (isset($error_message)) {
        echo "<script type='text/javascript'>alert('$error_message');</script>";
    }

    mysqli_close($conn);

?>
