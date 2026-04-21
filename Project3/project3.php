<?php
// Joshua Ciffer Project 3
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "project3dbConnect.php";
$username = $password = $message = "";
$errorMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $message = $_POST['message'];
    if ($conn) {
        echo "Database connected!<br>";
    } else {
        echo "Database connection failed!<br>";
    }
    $sql = "SELECT * FROM Users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        $errorMessage = "Invalid username or password. Message not saved.";
    } else {
        $sql = "INSERT INTO Messages (username, password, message) VALUES ('$username', '$password', '$message')";
        if ($conn->query($sql) === TRUE) {
            $errorMessage = "Message saved successfully!";
        } else {
            $errorMessage = "Error saving message.";
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<!-- Joshua Ciffer Project 3 -->
<html>
<head>
    <title>Project 3</title>
</head>
<body>
	<h2>Chat Application</h2>
	<div id="userList"></div>
	<hr>
	<div style="float:left; width:45%;">
		<strong>Enter your username & password to save a message.</strong><br><br>
		<form method="POST" action="">
			<input type="text" id="username" placeholder="Enter username"><br><br>
			<input type="password" id="password" placeholder="Enter password"><br><br>
			<strong>Your message:</strong><br>
			<textarea id="message" placeholder="Enter message" onkeyup="updateMessage()"></textarea>
		</form>
		<?php if ($errorMessage): ?>
            <div style="color: red;"><?= $errorMessage ?></div>
        <?php endif; ?>
	</div>
	<div style="float:right; width:45%;">
		<strong>Enter a username to view their saved message.</strong><br><br>
		<input type="text" id="viewUser" placeholder="Enter username"><br><br>
		<strong>Their message:</strong><br>
		<textarea id="chatBox" readonly></textarea>
	</div>
	<script>
		function updateMessage() {
			let data = new FormData();
			data.append("username", document.getElementById("username").value);
			data.append("password", document.getElementById("password").value);
			data.append("message", document.getElementById("message").value);
			fetch("project3sendMessage.php", {
				method: "POST",
				body: data
			});
		}
		function loadMessage() {
			let user = document.getElementById("viewUser").value;
			if (!user) {
				return;
			}
			fetch("project3getMessage.php?username=" + user)
			.then(res => res.json())
			.then(data => {
				let output = "";
				data.forEach(msg => {
					output += msg.username + ": " + msg.message + "\n";
				});
				document.getElementById("chatBox").value = output;
			});
		}
		function loadUsers() {
			fetch("project3getUsers.php")
			.then(res => res.json())
			.then(data => {
				let output = "Users: ";
				data.forEach(user => {
					output += user.username + " ";
				});
				document.getElementById("userList").innerText = output;
			});
		}
		setInterval(loadMessage, 1000);
		setInterval(loadUsers, 1000);
	</script>
</body>
</html>