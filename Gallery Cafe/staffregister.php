<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $date = $_POST['date'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    

   
    // Check if email already exists
    $checkEmail = "SELECT email FROM staffregister WHERE email=?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Email already registered.";
    } else {
        // Insert new user
        $insertSql = "INSERT INTO staffregister (firstname, lastname, gender, DOB, email, password)
                      VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("ssssss", $firstname, $lastname, $gender, $date, $email, $password);

        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $insertSql . "<br>" . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
