<?php
include 'connectio.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $dateOfBirth = $_POST['date'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Basic input validation
    if (empty($firstname) || empty($lastname) || empty($gender) || empty($dateOfBirth) || empty($email) || empty($password)) {
        echo "All fields are required.";
        exit();
    }

    // Hash the password securely
    

    // Check if email already exists
    $checkEmail = "SELECT email FROM users WHERE email=?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script type='text/javascript'>alert('Email Already Registered');</script>";
    } else {
        // Insert new user
        $insertSql = "INSERT INTO users (firstname, lastname, gender, date, email, password)
                      VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("ssssss", $firstname, $lastname, $gender, $dateOfBirth, $email, $password);

        if ($stmt->execute()) {
            echo "<script type='text/javascript'>alert('Registration Sucessful');</script>.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
