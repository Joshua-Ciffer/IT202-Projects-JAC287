<?php
// Joshua Ciffer Project 3
include "project3dbConnect.php";
$username = $_POST['username'];
$password = $_POST['password'];
$message = $_POST['message'];
$recipient = $_POST['recipient'];
$sql = "INSERT INTO Messages (username, password, message, recipient)
        VALUES ('$username', '$password', '$message', '$recipient')";
if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    echo "error";
}
$conn->close();
?>