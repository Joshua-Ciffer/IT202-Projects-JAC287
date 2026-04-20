<?php
// Joshua Ciffer Project 2
session_start();
include('project2dbConnect.php');
if (!isset($_SESSION['designerID'])) {
    header("Location: project2.html");
    exit();
}
$designerID = $_SESSION['designerID'];
$query = "SELECT 
            d.firstName AS dFirst, d.lastName AS dLast, d.designerID, d.phone AS dPhone, d.email AS dEmail,
            c.firstName AS cFirst, c.lastName AS cLast, c.clientID,
            ci.streetNumber, ci.streetName, ci.city, ci.state, ci.zip, ci.phone AS cPhone,
            ds.serviceID AS meetingID, ds.meetingDate, ds.meetingTime,
            sp.specID, sp.serviceType, sp.cost
          FROM Designers d
          JOIN DesignServices ds ON d.designerID = ds.designerID
          JOIN Clients c ON ds.clientID = c.clientID
          JOIN ClientInfo ci ON c.clientID = ci.clientID
          JOIN DesignSpecs sp ON c.clientID = sp.clientID
          WHERE d.designerID = '$designerID'";
$result = mysqli_query($db, $query);
include('project2navbar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Account</title>
    <link rel="stylesheet" href="project2.css">
    <style>
        body { 
            display: block; 
            height: auto; 
            padding: 20px; 
            background-attachment: fixed;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background-color: rgba(255, 255, 255, 0.9); 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #333; 
            padding: 10px; 
            text-align: left; 
        }
        th {
			background-color: #4CAF50;
			color: white;
		}
    </style>
</head>
<body>
    <h1>Designer Search Results</h1>
    <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
		<tr>
        <th>Designer Info</th>
        <th>Client Name & ID</th>
        <th>Address & Phone #</th>
        <th>Meeting Info</th>
        <th>Service Specs</th> 
		</tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>
                <strong><?php echo $row['dFirst'] . " " . $row['dLast']; ?><br>
                ID: <?php echo $row['designerID']; ?><br>
                Phone: <?php echo $row['dPhone']; ?></strong>
            </td>
            <td>
                <strong><?php echo $row['cFirst'] . " " . $row['cLast']; ?><br>
                ID: <?php echo $row['clientID']; ?></strong>
            </td>
            <td>
                <?php echo $row['streetNumber'] . " " . $row['streetName']; ?><br>
                <?php echo $row['city'] . ", " . $row['state'] . " " . $row['zip']; ?><br>
                <?php echo $row['cPhone']; ?>
            </td>
            <td>
                <strong>Meeting ID: <?php echo $row['meetingID']; ?></strong><br>
                Date: <?php echo $row['meetingDate']; ?><br>
                Time: <?php echo $row['meetingTime']; ?>
            </td>
            <td>
                <strong>Spec ID: <?php echo $row['specID']; ?></strong><br> Type: <?php echo $row['serviceType']; ?><br>
                Cost: $<?php echo number_format($row['cost'], 2); ?>
            </td>
        </tr>
    <?php endwhile; ?>
	</table>
    <?php else: ?>
        <p style="background: white; padding: 10px;">No clients found for Designer ID: <?php echo $designerID; ?></p>
    <?php endif; ?>
    <br>
    <a href="project2menu.php">Return to Menu</a>
</body>
</html>