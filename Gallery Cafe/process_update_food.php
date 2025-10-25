<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_id = $_POST['food_id'];
    $foodname = $_POST['foodname'] ?? '';
    $foodtype = $_POST['foodtype'] ?? '';
    $price = $_POST['price'] ?? '';
    $image = $_FILES['image'] ?? null;
    $image_path = '';

    if (isset($_POST['submit'])) {
        // Validate inputs (add more validation as needed)
        if (empty($foodname) || empty($foodtype) || empty($price)) {
            echo "All fields are required.";
            exit();
        }

        // Handle image upload if a file was uploaded
        if ($image && $image['tmp_name']) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($image["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if image file is an actual image or fake image
            $check = getimagesize($image["image"]);
            if ($check === false) {
                echo "File is not an image.";
                exit();
            }

            // Check file size (e.g., max 5MB)
            if ($image["size"] > 5000000) {
                echo "Sorry, your file is too large.";
                exit();
            }

            // Allow certain file formats
            if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                exit();
            }

            // Attempt to upload file
            if (move_uploaded_file($image["image"], $target_file)) {
                $image_path = $target_file;
            } else {
                echo "Sorry, there was an error uploading your file.";
                exit();
            }
        }

        // Update the food details in the database
        if ($image_path) {
            $updateSQL = "UPDATE food_item SET foodname = ?, foodtype = ?, price = ?, image = ? WHERE food_id = ?";
            $stmt = $conn->prepare($updateSQL);
            $stmt->bind_param("sssdi", $foodname, $foodtype, $price, $image_path, $food_id);
        } else {
            $updateSQL = "UPDATE food_item SET foodname = ?, foodtype = ?, price = ? WHERE food_id = ?";
            $stmt = $conn->prepare($updateSQL);
            $stmt->bind_param("sssi", $foodname, $foodtype, $price, $food_id);
        }

        if ($stmt->execute()) {
            echo "Food updated successfully!";
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
        $stmt->close();
        header("Location: ManageItem.php"); // Redirect to avoid form resubmission
        exit();
    }
} else {
    header("Location: ManageItem.php");
    exit();
}
?>
