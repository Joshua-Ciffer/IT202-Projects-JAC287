<!DOCTYPE html>
<!-- Joshua Ciffer Project 2 -->
<html>
<style>
    .navbar {
        background-color: #333;
        overflow: hidden;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        display: flex;
        justify-content: center;
        z-index: 1000;
    }
    .navbar a {
        color: white;
        padding: 14px 16px;
        text-decoration: none;
        text-align: center;
        font-weight: bold;
        font-size: 14px;
    }
    .navbar a:hover {
        background-color: #4CAF50;
        color: black;
    }
	.navbar a.mainMenu {
		background-color: #45a049;
	}
    .navbar a.logout {
        background-color: #f44336;
    }
    body {
		padding-top: 60px !important;
	}
</style>
<div class="navbar">
    <a href="project2menu.php" class="mainMenu">Main Menu</a>
    <a href="project2search.php">Search Account</a>
    <a href="project2book.php">Book Meeting</a>
    <a href="project2cancel.php">Cancel Meeting</a>
    <a href="project2design.php">View Design Specs</a>
    <a href="project2request.php">Request Additional Services</a>
    <a href="project2create.php">New Client</a>
    <a href="project2logout.php" class="logout">Logout</a>
</div>
</html>