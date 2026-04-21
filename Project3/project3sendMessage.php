<?php
// Joshua Ciffer Project 3
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "project3dbConnect.php";
$username = $_POST['username'];
$password = $_POST['password'];
$message = $_POST['message'];
$sql = "SELECT * FROM Messages WHERE username='$username' AND passwd='$password'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $sql = "UPDATE Messages SET message='$message' WHERE username='$username' AND passwd='$password'";
    $conn->query($sql);
} else {
    echo "Invalid login info, message not saved!";
}
$conn->close();
?>