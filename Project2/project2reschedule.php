<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
	header("Location: project2.html");
	exit();
}
$mID = isset($_GET['mID']) ? mysqli_real_escape_string($db, $_GET['mID']) : '';
if (isset($_POST['submitReschedule'])) {
    $meetingID = mysqli_real_escape_string($db, $_POST['meetingID']);
    $newDate = mysqli_real_escape_string($db, $_POST['newDate']);
    $newTime = mysqli_real_escape_string($db, $_POST['newTime']);
    $infoQuery = "SELECT clientID, designerID FROM DesignServices WHERE serviceID = '$meetingID'";
    $infoResult = mysqli_query($db, $infoQuery);
    $info = mysqli_fetch_assoc($infoResult);
    $cID = $info['clientID'];
    $dID = $info['designerID'];
    $updateQuery = "UPDATE DesignServices SET meetingDate = '$newDate', meetingTime = '$newTime' WHERE serviceID = '$meetingID'";
    if (mysqli_query($db, $updateQuery)) {
        echo "<script>
            alert('Meeting Rescheduled! Designer ID: $dID - Client ID: $cID - Meeting ID: $meetingID - New Appointment: $newDate at $newTime');
            window.location.href = 'project2menu.php';
        </script>";
        exit();
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reschedule Meeting</title>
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
			box-shadow: 0 0 10px #000;
		}
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Reschedule Meeting</h2>
        <form action="project2reschedule.php" method="POST">
            <input type="hidden" name="meetingID" value="<?php echo $mID; ?>">
            <p>Updating Meeting ID: <strong><?php echo $mID; ?></strong></p>
            <label>New Date:</label>
            <input type="date" name="newDate" required>
            <label>New Time:</label>
            <input type="time" name="newTime" required>
            <div style="margin-top:20px;">
                <input type="submit" name="submitReschedule" value="Update Schedule">
				<input type="button" value="Go Back" onclick="window.location.href='project2cancel.php';">
            </div>
        </form>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>