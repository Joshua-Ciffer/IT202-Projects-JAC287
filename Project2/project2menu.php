<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
    header("Location: project2.html");
    exit();
}
$designerID = $_SESSION['designerID'];
$nameQuery = "SELECT firstName, lastName FROM Designers WHERE designerID = '$designerID'";
$nameResult = mysqli_query($db, $nameQuery);
$nameRow = mysqli_fetch_assoc($nameResult);
$fullName = $nameRow['firstName'] . " " . $nameRow['lastName'];
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Luxe Living Menu</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body { 
            display: block; 
            padding-top: 80px; 
            text-align: center;
            background-attachment: fixed;
        }
        .menuContainer {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            width: 60%;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .gridContainer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        .menuButton {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
            transition: 0.3s;
        }
        .menuButton:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
        .logoutButton {
			background-color: #f44336;
			grid-column: span 2;
		}
        .logoutButton:hover {
			background-color: #d32f2f;
		}
    </style>
</head>
<body>
    <div class="menuContainer">
        <h1>Welcome, <?php echo $fullName; ?></h1>
        <p>Designer ID: <strong><?php echo $designerID; ?></strong></p>
        <hr>
        <h3>Main Transaction Menu</h3>
        <div class="gridContainer">
            <a href="project2search.php" class="menuButton">Search Designer Account</a>
            <a href="project2book.php" class="menuButton">Book Client Design Meeting</a>
            <a href="project2cancel.php" class="menuButton">Cancel Design Meeting</a>
            <a href="project2design.php" class="menuButton">Design Services Specs</a>
            <a href="project2request.php" class="menuButton">Request Additional Design Services</a>
            <a href="project2create.php" class="menuButton">Create New Client Account</a>
			<a href="project2logout.php" class="menuButton logoutButton">Logout</a>
        </div>
    </div>
</body>
</html>