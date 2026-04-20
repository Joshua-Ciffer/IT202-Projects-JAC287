<?php
// Joshua Ciffer Project 3
include "project3dbConnect.php";
$recipient = $_GET['recipient'];
$sql = "SELECT * FROM Messages 
        WHERE recipient='$recipient' 
        ORDER BY created_at ASC";
$result = $conn->query($sql);
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
$conn->close();
?>