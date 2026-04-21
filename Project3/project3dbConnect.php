<?php
// Joshua Ciffer Project 3
$hostname = "sql1.njit.edu";
$username = "jac287";
$password = "IT202database.";
$project  = "jac287";
$conn = mysqli_connect($hostname, $username, $password, $project);
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}
?>