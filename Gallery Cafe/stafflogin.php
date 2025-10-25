<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basic input validation
    if (empty($email) || empty($password)) {
        echo "Please enter both email and password.";
        exit();
    }

    // Escape input to prevent SQL injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Query to check if the user exists
    $sql = "SELECT * FROM staffregister WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Verify the password
        if ($password == $row['password']) { // Since you requested not to hash the password
            // Start the session and set session variables
            session_start();
            $_SESSION['email'] = $row['email'];
            $_SESSION['firstname'] = $row['firstname'];
            $_SESSION['lastname'] = $row['lastname'];

            // Redirect to the home page or dashboard
            header("Location: staffpage.html");
            exit();
        } else {
            $error_message = "Invalid email or password.";
        }
    } else {
        $error_message = "Invalid email or password.";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Login | Gallery View</title>
  <link rel="stylesheet" href="stafflogin.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="wrapper">
    <form action="stafflogin.php" id="stafflogin" method="post">
      <h1>Staff Login</h1>
      <div class="input-box">
        <input type="text" placeholder="Email" required name="email" id="username">
        <i class='bx bxs-user'></i>
      </div>
      <div class="input-box">
        <input type="password" placeholder="Password" required name="password" id="password">
        <i class='bx bxs-lock-alt' ></i>
      </div>
      <?php
      if (!empty($error_message)) {
          echo "<div class='error-message'>$error_message</div>";
      }
      ?>
      <button type="submit" class="btn">Login</button> <br> <br>
      <div class="register-link">
        <p>Dont have an account? <a href="#">Please Contact Admin</a></p>
      </div>
      <a href="signin.html">Logout</a>
    </form>
  </div>
</body>
</html>
