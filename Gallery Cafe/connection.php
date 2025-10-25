<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Selecting MYSQL DATABASE (GALLERY VIEW CAFE)</title>
</head>
<body>
    
<?php
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'galleryview112';

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

//echo "Connected successfully";

$db_selected = mysqli_select_db($conn, $dbname);

if (!$db_selected) {
    die("Could not select the database: " . mysqli_error($conn));
} else {
    // echo "Database selected";
}
?>

</body>
</html>
