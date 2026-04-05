<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID']) || !isset($_SESSION['bookingClientId'])) {
    header("Location: project2book.php");
    exit();
}
$designerID = $_SESSION['designerID'];
$clientID = $_SESSION['bookingClientId'];
if (isset($_POST['submitBooking'])) {
    $date = mysqli_real_escape_string($db, $_POST['meetingDate']);
    $time = mysqli_real_escape_string($db, $_POST['meetingTime']);
    $meetingID = rand(300, 399); 
    $sql = "INSERT INTO DesignServices (serviceID, clientID, designerID, meetingDate, meetingTime) 
            VALUES ('$meetingID', '$clientID', '$designerID', '$date', '$time')";
    if (mysqli_query($db, $sql)) {
        echo "<script>
                alert('Design meeting has been booked! Meeting ID: $meetingID');
                window.location.href = 'project2book.php';
              </script>";
        unset($_SESSION['bookingClientId']);
        exit();
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Finalize Booking</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body {
			display: block;
			padding: 50px;
			background-attachment: fixed;
		}
        .formBox { 
            background: rgba(255, 255, 255, 0.9); 
            padding: 30px; 
            border-radius: 10px; 
            width: 450px; 
            margin: auto; 
            box-shadow: 0px 0px 10px #000;
        }
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Booking for Client ID: <?php echo $clientID; ?></h2>
        <form action="project2finalizeBooking.php" method="POST" onsubmit="return confirm('Press OK to book the design meeting. Press cancel to go back.')">
            <label>Meeting Date:</label>
            <input type="date" name="meetingDate" required>
            <label>Meeting Time:</label>
            <input type="time" name="meetingTime" required>
            <div style="margin-top: 20px;">
                <input type="submit" name="submitBooking" value="Book Meeting">
				<input type="button" value="Go Back" onclick="window.location.href='project2book.php';">
            </div>
        </form>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>