<?php
// Joshua Ciffer Project 3
include "project3dbConnect.php";
$sql = "SELECT username FROM Messages";
$result = $conn->query($sql);
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
echo json_encode($users);
$conn->close();
?>