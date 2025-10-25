<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and decode the JSON data
    $cartData = json_decode($_POST['cartData'], true);
    
    // Check if cart data is not empty
    if (empty($cartData)) {
        echo "Cart is empty!";
        exit();
    }

    // Prepare the SQL statement
    $insertSQL = "INSERT INTO preorder (customername, email, contactnumber, quantity, foodtype, foodname, date, time)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSQL);
    
    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit();
    }

    // Bind and execute the statement for each item in the cart
    foreach ($cartData as $item) {
        $customername = $item['customerName'];
        $email = $item['email'];
        $contact = $item['contactNumber'];
        $quantity = $item['quantity'];
        $foodtype = $item['foodType'];
        $foodname = $item['foodName'];
        $date = $item['date'];
        $time = $item['time'];
        
        $stmt->bind_param("ssssssss", $customername, $email, $contact, $quantity, $foodtype, $foodname, $date, $time);
        
        if ($stmt->execute() === false) {
            echo "Error executing statement: " . $stmt->error;
            exit();
        }
    }

    echo "Preorder Added Successfully";
    $stmt->close();
    $conn->close();
}
?>
