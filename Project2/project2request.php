<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
	header("Location: project2.html");
	exit();
}
if (isset($_POST['addSpec'])) {
    $clientID = mysqli_real_escape_string($db, $_POST['clientID']);
    $serviceType = mysqli_real_escape_string($db, $_POST['serviceType']);
    $cost = mysqli_real_escape_string($db, $_POST['cost']);
    $check = mysqli_query($db, "SELECT * FROM Clients WHERE clientID = '$clientID'");
    if (mysqli_num_rows($check) > 0) {
        $newSpecID = rand(411, 499); 
        $sql = "INSERT INTO DesignSpecs (specID, clientID, serviceType, cost) 
                VALUES ('$newSpecID', '$clientID', '$serviceType', '$cost')";
        if (mysqli_query($db, $sql)) {
            echo "<script>
                    alert('Additional Design Specs Requested! Spec ID: $newSpecID - Client ID: $clientID - Service: $serviceType');
                    window.location.href = 'project2menu.php';
                  </script>";
        }
    } else {
        echo "<script>alert('Error: Client ID $clientID does not exist. Create the account first.');</script>";
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Additional Specs</title>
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
            width: 450px; 
            margin: auto; 
            box-shadow: 0 0 10px #000; 
        }
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Request Additional Design Services</h2>
        <form action="project2request.php" method="POST">
            <label>Client ID:</label>
            <input type="text" name="clientID" required placeholder="e.g. 201">
            <label>Service Type:</label>
            <select name="serviceType" required>
                <option value="Kitchen Remodel">Kitchen Remodel</option>
                <option value="Interior Design">Interior Design</option>
                <option value="Landscape Design">Landscape Design</option>
                <option value="Lighting Design">Lighting Design</option>
                <option value="Office Layout">Office Layout</option>
                <option value="Full Home Design">Full Home Design</option>
            </select>
			<br><br>
            <label>Estimated Cost ($):</label>
            <input type="number" name="cost" step="0.01" required placeholder="5000.00">
            <div style="margin-top:20px;">
                <input type="submit" name="addSpec" value="Submit Request">
                <input type="reset" value="Clear">
            </div>
        </form>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>