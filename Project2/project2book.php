<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
    header("Location: project2.html");
    exit();
}
$designerID = $_SESSION['designerID'];
if (isset($_POST['verifyClient'])) {
    $clientID = mysqli_real_escape_string($db, $_POST['clientID']);
    $fName = mysqli_real_escape_string($db, $_POST['fName']);
    $lName = mysqli_real_escape_string($db, $_POST['lName']);
    $query = "SELECT * FROM Clients WHERE clientID = '$clientID' AND firstName = '$fName' AND lastName = '$lName'";
    $result = mysqli_query($db, $query);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['bookingClientId'] = $clientID;
        header("Location: project2finalizeBooking.php");
        exit();
    } else {
        echo "<script>
            if (confirm('Client $fName $lName (ID: $clientID) does not exist in the database. Click OK to re-enter data. Click CANCEL to create a new client account.')) {
                window.location.href = 'project2book.php';
            } else {
                window.location.href = 'project2create.php';
            }
        </script>";
        exit();
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Meeting</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body {
			display: block;
			height: auto;
			padding: 50px;
			background-attachment: fixed;
		}
        .formBox { 
            background: rgba(255, 255, 255, 0.9); 
            padding: 30px; 
            border-radius: 10px; 
            width: 400px; 
            margin: 50px auto; 
            box-shadow: 0px 0px 10px #000;
        }
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Verify Client for Booking</h2>
        <form action="project2book.php" method="POST">
            <p>Please enter the client details exactly as they appear in their account.</p>
            <label for="fName">Client First Name:</label>
            <input type="text" name="fName" id="fName" required placeholder="First Name"><br><br>
            <label for="lName">Client Last Name:</label>
            <input type="text" name="lName" id="lName" required placeholder="Last Name"><br><br>
            <label for="clientID">Client ID:</label>
            <input type="text" name="clientID" id="clientID" required placeholder="e.g. 201">
            <input type="submit" name="verifyClient" value="Verify Client">
        </form>
		<br>
		<a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>