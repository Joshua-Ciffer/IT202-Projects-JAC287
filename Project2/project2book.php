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
    $query = "SELECT * FROM Clients WHERE clientID = '$clientID'";
    $result = mysqli_query($db, $query);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['bookingClientId'] = $clientID;
        header("Location: project2finalizeBooking.php");
        exit();
    } else {
        echo "<script>
            if (confirm('Client ID $clientID does not exist in the database. Click OK to re-enter data. Click CANCEL to create a new client account.')) {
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
            <p>Please enter the Client ID to verify their account before booking a meeting.</p>
            <label>Client ID:</label>
            <input type="text" name="clientID" required placeholder="e.g. 201">
            <input type="submit" name="verifyClient" value="Check Client">
            <input type="reset" value="Clear">
        </form>
		<br>
		<a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>