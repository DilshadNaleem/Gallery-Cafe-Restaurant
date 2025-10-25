<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Food Item</title>
    <style>
        /* Basic CSS for Update Food Item Form */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .form-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
        }

        .form-container label {
            margin-bottom: 5px;
            color: #555;
        }

        .form-container input[type="text"],
        .form-container textarea,
        .form-container input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-container textarea {
            resize: vertical;
            height: 100px;
        }

        .form-container button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            align-self: center;
        }

        .form-container button:hover {
            background-color: #45a049;
        }
        body {
            background: linear-gradient(135deg, #8e99f3, #5c6bc0);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Update Food Item</h2>
        <?php
        include 'connection.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $food_id = intval($_POST['food_id']);
            // Retrieve the food item data from the database to pre-fill the update form
            $sql = "SELECT * FROM food_item WHERE food_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $food_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $food_item = $result->fetch_assoc();

            // Display the update form pre-filled with the food item data
            if ($food_item) {
                echo '<form action="process_update_food.php" method="post" enctype="multipart/form-data">';
                echo '<input type="hidden" name="food_id" value="' . htmlspecialchars($food_item['food_id']) . '">';
                echo '<label for="foodname">Name:</label>';
                echo '<input type="text" id="foodname" name="foodname" value="' . htmlspecialchars($food_item['foodname']) . '"><br>';
                echo '<label for="foodtype">Type:</label>';
                echo '<input type="text" id="foodtype" name="foodtype" value="' . htmlspecialchars($food_item['foodtype']) . '"><br>';
                echo '<label for="description">Description:</label>';
                echo '<textarea id="description" name="description">' . htmlspecialchars($food_item['description']) . '</textarea><br>';
                echo '<label for="price">Price:</label>';
                echo '<input type="text" id="price" name="price" value="' . htmlspecialchars($food_item['price']) . '"><br>';
                echo '<label for="image">Image:</label>';
                echo '<input type="file" id="image" name="image"><br>';
                echo '<button type="submit">Update</button>';
                echo '</form>';
            } else {
                echo 'Food item not found.';
            }

            $stmt->close();
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
