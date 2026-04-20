<?php
// Joshua Ciffer Project 3
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "project3dbConnect.php";
$username = $_GET['username'];
$sql = "SELECT * FROM Messages 
        WHERE username='$username'";
$result = $conn->query($sql);
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
$conn->close();
?>