<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) { 
    header("Location: project2.html"); 
    exit(); 
}
$specData = null;
if (isset($_POST['searchSpecs'])) {
    $clientID = mysqli_real_escape_string($db, $_POST['clientID']);
    $query = "SELECT c.firstName, c.lastName, s.serviceType, s.cost, s.specID 
              FROM Clients c 
              JOIN DesignSpecs s ON c.clientID = s.clientID 
              WHERE c.clientID = '$clientID'";
    $result = mysqli_query($db, $query);
    if (mysqli_num_rows($result) > 0) {
        $specData = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('No design specs found for Client ID: $clientID');</script>";
    }
}
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Design Specs</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body {
			display: block;
			padding: 50px;
		}
        .container { 
            background: rgba(255, 255, 255, 0.9); 
            padding: 30px; 
            border-radius: 10px; 
            width: 500px; 
            margin: auto; 
            box-shadow: 0 0 10px #000; 
        }
        .resultBox { 
            margin-top: 20px; 
            padding: 15px; 
            border-top: 2px solid #4CAF50; 
            background: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>View Design Specs</h2>
        <form action="project2design.php" method="POST">
            <label>Enter Client ID:</label>
            <input type="text" name="clientID" required placeholder="e.g. 201">
            <input type="submit" name="searchSpecs" value="Fetch Specs">
        </form>
        <?php if ($specData): ?>
            <div class="resultBox">
                <h3>Spec Details for <?php echo $specData['firstName'] . " " . $specData['lastName']; ?></h3>
                <p><strong>Spec ID:</strong> <?php echo $specData['specID']; ?></p>
                <p><strong>Service Type:</strong> <?php echo $specData['serviceType']; ?></p>
                <p><strong>Project Cost:</strong> $<?php echo number_format($specData['cost'], 2); ?></p>
                <button onclick="window.print()">Print Specs</button>
            </div>
        <?php endif; ?>
		<br>
        <a href="project2menu.php">Return to Menu</a>
    </div>
</body>
</html>