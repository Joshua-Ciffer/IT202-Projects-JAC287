<?php
// Joshua Ciffer Project 2
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('project2dbConnect.php'); 
$firstName = strtolower(mysqli_real_escape_string($db, $_POST['firstName']));
$lastName  = strtolower(mysqli_real_escape_string($db, $_POST['lastName']));
$designerID = mysqli_real_escape_string($db, $_POST['ID']);
$password = mysqli_real_escape_string($db, $_POST['password']);
$transaction = $_POST['transaction'];
$query = "SELECT * FROM Designers 
          WHERE designerID = '$designerID' 
          AND LOWER(firstName) = '$firstName' 
          AND LOWER(lastName) = '$lastName' 
          AND password = '$password'";
$result = mysqli_query($db, $query);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $fName = ucfirst($row['firstName']);
    $lName = ucfirst($row['lastName']);
    session_start();
    $_SESSION['designerID'] = $designerID;
    echo "<script>
            alert('Welcome $fName $lName! The transaction type you have selected is: $transaction');
            window.location.href = 'project2$transaction.php'; 
          </script>";
} else {
    echo "<script>
            alert('Invalid Login Credentials'); 
            window.location.href='project2.html';
          </script>";
}
?>