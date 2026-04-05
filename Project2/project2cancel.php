<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
	header("Location: project2.html");
	exit();
}
if (isset($_POST['checkMeeting'])) {
    $meetingID = mysqli_real_escape_string($db, $_POST['meetingID']);
    $checkQuery = "SELECT * FROM DesignServices WHERE serviceID = '$meetingID'";
    $checkResult = mysqli_query($db, $checkQuery);
    if (mysqli_num_rows($checkResult) > 0) {
        $meeting = mysqli_fetch_assoc($checkResult);
        $clientID = $meeting['clientID'];
        $designerID = $meeting['designerID'];
        $specsQuery = "SELECT * FROM DesignSpecs WHERE clientID = '$clientID'";
        $specsResult = mysqli_query($db, $specsQuery);
        if (mysqli_num_rows($specsResult) == 0) {
            echo "<script>
                if (confirm('Confirm cancellation for Meeting ID: $meetingID?')) {
                    window.location.href = 'project2cancel.php?confirmDelete=$meetingID&cID=$clientID&dID=$designerID';
                }
            </script>";
        } else {
            echo "<script>
                if (confirm('Design specs exist for this client. Would you like to reschedule instead? Press OK to reschedule, press CANCEL to abort.')) {
                    window.location.href = 'project2reschedule.php?mID=$meetingID';
                } else {
                    alert('Cancellation aborted by user.');
                }
            </script>";
        }
    } else {
        echo "<script>alert('Meeting ID $meetingID does not exist. Please check your information and try again.');</script>";
    }
}
if (isset($_GET['confirmDelete'])) {
    $mID = $_GET['confirmDelete'];
    $cID = $_GET['cID'];
    $dID = $_GET['dID'];
    $deleteQuery = "DELETE FROM DesignServices WHERE serviceID = '$mID'";
    if (mysqli_query($db, $deleteQuery)) {
        echo "<script>
            alert('Meeting Cancelled. Designer ID: $dID - Client ID: $cID - Meeting ID: $mID');
            window.location.href = 'project2menu.php';
        </script>";
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cancel Meeting</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body {
			display: block;
			padding: 50px;
		}
        .formBox {
			background: rgba(255, 255, 255, 0.9);
			padding: 30px; 
			border-radius: 10px;
			width: 400px;
			margin: auto;
		}
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Cancel a Design Meeting</h2>
        <form action="project2cancel.php" method="POST">
            <label>Enter Meeting ID:</label>
            <input type="text" name="meetingID" required>
            <input type="submit" name="checkMeeting" value="Cancel Meeting">
        </form>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>