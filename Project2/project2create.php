<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
	header("Location: project2.html");
	exit();
}
if (isset($_POST['createClient'])) {
    $fName = mysqli_real_escape_string($db, $_POST['fName']);
    $lName = mysqli_real_escape_string($db, $_POST['lName']);
    $streetNum = mysqli_real_escape_string($db, $_POST['streetNum']);
    $streetName = mysqli_real_escape_string($db, $_POST['streetName']);
    $city = mysqli_real_escape_string($db, $_POST['city']);
    $state = mysqli_real_escape_string($db, $_POST['state']);
    $zip = mysqli_real_escape_string($db, $_POST['zip']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $newClientID = rand(200, 299); 
    $sql1 = "INSERT INTO Clients (clientID, firstName, lastName) VALUES ('$newClientID', '$fName', '$lName')";
    $sql2 = "INSERT INTO ClientInfo (clientID, streetNumber, streetName, city, state, zip, phone) 
             VALUES ('$newClientID', '$streetNum', '$streetName', '$city', '$state', '$zip', '$phone')";
    if (mysqli_query($db, $sql1) && mysqli_query($db, $sql2)) {
        echo "<script>
                alert('New Client Account Created! Client ID: $newClientID - Name: $fName $lName');
                window.location.href = 'project2menu.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Client Account</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body {
			display: block;
			padding: 20px;
		}
        .formBox {
			background: rgba(255, 255, 255, 0.9);
			padding: 25px;
			border-radius: 10px;
			width: 500px;
			margin: auto;
			box-shadow: 0 0 10px #000;
		}
        .row {
			display: flex;
			gap: 10px;
			margin-bottom: 10px;
		}
        .row input {
			flex: 1;
		}
    </style>
</head>
<body>
    <div class="formBox">
        <h2>Create Account</h2>
        <form action="project2create.php" method="POST">
            <div class="row">
                <input type="text" name="fName" placeholder="First Name" required>
                <input type="text" name="lName" placeholder="Last Name" required>
            </div>
            <div class="row">
                <input type="text" name="streetNum" placeholder="St Number" required style="flex: 0.3;">
                <input type="text" name="streetName" placeholder="Street Name" required>
            </div>
            <div class="row">
                <input type="text" name="city" placeholder="City" required>
                <input type="text" name="state" placeholder="State (NJ)" required>
                <input type="text" name="zip" placeholder="Zip" required maxlength="5">
            </div>
            <input type="text" name="phone" placeholder="Phone Number (e.g. 973-555-1234)" required>
            <div style="margin-top:20px;">
                <input type="submit" name="createClient" value="Create Account">
                <input type="reset" value="Clear Form">
            </div>
        </form>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>