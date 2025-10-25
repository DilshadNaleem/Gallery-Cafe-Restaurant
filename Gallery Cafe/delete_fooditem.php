<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $food_id = intval($_POST['food_id']);
    $sql = "DELETE FROM food_item WHERE food_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $food_id);

    if ($stmt->execute()) {
        echo 'Food item deleted successfully.';
    } else {
        echo 'Error deleting food item.';
    }

    $stmt->close();
}

$conn->close();
?>
