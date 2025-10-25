


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Food | Staff</title>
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



   

    <?php
include 'connection.php';

$sql = "SELECT * FROM food_item";
$result = $conn->query($sql);

echo '<div class="container">';
echo '<h2>View Food Items</h2>';

if ($result->num_rows > 0) {
    echo '<table class="food-table">';
    echo '<tr><th>Food ID</th><th>Name</th><th>Type</th><th>Description</th><th>Price</th><th>Image</th></tr>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td class="food-cell">' . htmlspecialchars($row['food_id']) . '</td>';
        echo '<td class="food-cell">' . htmlspecialchars($row['foodname']) . '</td>';
        echo '<td class="food-cell">' . htmlspecialchars($row['foodtype']) . '</td>';
        echo '<td class="food-cell"a>' . htmlspecialchars($row['description']) . '</td>';
        echo '<td class="food-cell">$' . htmlspecialchars($row['price']) . '</td>';
        echo '<td class="food-cell"><img src="uploads/' . htmlspecialchars($row['image']) . '" alt="" class="food-image"></td>';
        echo '<td class="action-cell">';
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
