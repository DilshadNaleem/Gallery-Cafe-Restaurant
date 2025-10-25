<?php
include 'connection.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $foodname = mysqli_real_escape_string($conn, $_POST["foodname"]);
    $foodtype = mysqli_real_escape_string($conn, $_POST["foodtype"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);

    // Check if price is set and not empty
    if (isset($_POST["price"]) && !empty($_POST["price"])) {
        $price = mysqli_real_escape_string($conn, $_POST["price"]);

        // File upload handling
        $targetDir = __DIR__ . "/uploads/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if "uploads" directory exists, create it if not
        if (!file_exists($targetDir)) {
            if (!mkdir($targetDir, 0777, true)) {
                die("Failed to create directories...");
            }
        }

        // Check if image file is a valid image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            die("File is not a valid image.");
        }

        // Check file size (5MB maximum)
        if ($_FILES["image"]["size"] > 5000000) {
            die("Sorry, your file is too large.");
        }

        // Allow certain file formats
        $allowedFormats = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageFileType, $allowedFormats)) {
            die("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            die("Sorry, your file was not uploaded.");
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                echo "<script>alert('Successfuly added');</script>";
                
                $sql = "INSERT INTO food_item (foodname, foodtype, description, image, price) VALUES ('$foodname', '$foodtype', '$description', '" . basename($_FILES["image"]["name"]) . "', '$price')";

                if ($conn->query($sql) === TRUE) {
                    echo "<script>alert('Food item added successfully!');</script>";
                } else {
                    die("Error: " . $sql . "<br>" . $conn->error);
                }
            } else {
                die("Sorry, there was an error uploading your file.");
            }
        }
    } else {
        echo "<script>alert('Error: Price is empty');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Items | ADMIN</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-right: 5%;
        }

        h2 {
            color: #333;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        input {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="file"] {
            border: none;
        }

        textarea{
            display: block;
            margin-bottom: 8px;
            color: #333;
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            font-size: 15px;
            background-color: #4CAF50;
            color: #fff;
            padding: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 8px;
        }

        button:hover {
            background-color: #006400;
        }

        a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            display: block;
            margin-top: 20px;
        }

        a:hover {
            color: red;
        }

        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

html{
    scroll-behavior: smooth;
}

section{
    width: 100%;
    height: 100vh;
}

section nav{
    display: flex;
    justify-content: space-around;
    align-items: center;
    right: 0;
    left: 0;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 1000;
}

section nav .logo img{
    width: 100px;
    cursor: pointer;
    margin: 7px 0;
}

section nav ul{
    list-style: none;
}

section nav ul li{
    display: inline-block;
    margin: 0 15px;
}

section nav ul li a{
    text-decoration: none;
    color: #000;
    font-weight: 500;
    font-size: 17px;
    transition: 0.1s;
}

section nav ul li a::after{
    content: '';
    width: 0;
    height: 2px;
    background: #fac031;
    display: block;
    transition: 0.2s linear;
}

section nav ul li a:hover::after{
    width: 100%;
}

section nav ul li a:hover{
    color: #fac031;
}

section nav .icon i{
    font-size: 18px;
    color: #000;
    margin: 0 5px;
    cursor: pointer;
    transition: 0.3s;
}

section nav .icon i:hover{
    color: #fac031;
}

nav {
    display: none;
    opacity: 0;
    transition: opacity 0.5s ease, display 0s 0.5s;
}

#trigger-area:hover + nav,
nav:hover {
    display: flex;
    opacity: 1;
    transition: opacity 0.5s ease, display 0s;
}

#trigger-area {
    height: 50px;
    background: transparent;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1;
}

section.content {
    padding-top: 60px; 
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.food-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.food-table th, .food-table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.food-table th {
    background-color: #f2f2f2;
    color: #333;
}

.food-image {
    max-width: 100px;
    height: auto;
    display: block;
    margin: 0 auto;
}

.food-table td:last-child {
    text-align: center;
}

.food-table a {
    text-decoration: none;
    color: #333;
    margin-right: 10px;
}

.food-table a:hover {
    color: red;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.food-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px; /* Adjust the spacing between rows */
}

.food-table th, .food-table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.food-table th {
    background-color: #f2f2f2;
    color: #333;
}

.food-image {
    max-width: 100px;
    height: auto;
    display: block;
    margin: 0 auto;
}

.action-cell {
    text-align: center;
}

.spacer-cell {
    height: 20px; /* Adjust the height of the spacer between rows */
    background-color: #f5f5f5;
}

    </style>
</head>
<body>

<section id="Home">
        <div id="trigger-area"></div>
                <nav>
                    <div class="logo">
                        <img src="image/logo.png">
                    </div>
        
                    <ul>
                        <li><a href="AdminPage.html">Home</a></li>
                        <li><a href="ManageCustomers.php">Manage Customers</a></li>
                        <li><a href="ManageStaff.php">Manage Staff</a></li>
                        <li><a href="ManageParking.php">Manage Parking</a></li>
                        <li><a href="ManagePreOrder.php">Manage Order</a></li>
                        <li><a href="ManageItem.php">Manage Item</a></li>
                        <li> <a href="AdminLogin.html">Logout</a></li>
                    </ul>
        
                    <div class="icon">
                        <i class="fa-solid fa-heart"></i>
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    
                    <div class="search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span class="search-icon material-symbols-outlined"></span>
                        <input type="search" class="search-input" placeholder="Search"> 
                    </div>
                </nav>

    <div class="container">
        <h2>Add Food Items</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label for="foodname">Food Name</label>
            <input type="text" id="foodname" name="foodname" required>

            <label for="foodtype">Food Type</label>
            <input type="text" id="foodtype" name="foodtype" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" required></textarea>

            <label for="price">Price</label>
            <input type="text" id="price" name="price" required>

            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <button type="submit">Add Food</button>
        </form>
        <br> <br> <br> <br> <br>

        <div class="container">
    

    <?php
include 'connection.php';

$sql = "SELECT * FROM food_item";
$result = $conn->query($sql);

echo '<div class="container">';
echo '<h2>Manage Food Items</h2>';

if ($result->num_rows > 0) {
    echo '<table class="food-table">';
    echo '<tr><th>Food ID</th><th>Name</th><th>Type</th><th>Description</th><th>Price</th><th>Image</th><th>Actions</th></tr>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td class="food-cell">' . htmlspecialchars($row['food_id']) . '</td>';
        echo '<td class="food-cell">' . htmlspecialchars($row['foodname']) . '</td>';
        echo '<td class="food-cell">' . htmlspecialchars($row['foodtype']) . '</td>';
        echo '<td class="food-cell"a>' . htmlspecialchars($row['description']) . '</td>';
        echo '<td class="food-cell">$' . htmlspecialchars($row['price']) . '</td>';
        echo '<td class="food-cell"><img src="uploads/' . htmlspecialchars($row['image']) . '" alt="" class="food-image"></td>';
        echo '<td class="action-cell">';
        echo '<form action="update_fooditem.php" method="post" style="display:inline-block;">';
        echo '<input type="hidden" name="food_id" value="' . htmlspecialchars($row['food_id']) . '">';
        echo '<button type="submit" class="update-button">Update</button>';
        echo '</form>';
        echo '<form action="delete_fooditem.php" method="post" style="display:inline-block;">';
        echo '<input type="hidden" name="food_id" value="' . htmlspecialchars($row['food_id']) . '">';
        echo '<button type="submit" class="delete-button">Delete</button>';
        echo '</form>';
        echo '</td>';
        echo '</tr>';

        // Add a blank row for spacing between entries
        echo '<tr><td colspan="7" class="spacer-cell">&nbsp;</td></tr>';
    }

    echo '</table>';
} else {
    echo 'No Food Items Found.';
}

echo '</div>';

// Close database connection
$conn->close();
?>


</div>

</body>
</html>
