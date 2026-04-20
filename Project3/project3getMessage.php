<?php
// Joshua Ciffer Project 3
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