<?php
// Joshua Ciffer Project 2
session_start();
session_unset();
session_destroy();
header("Location: project2.html");
exit();
?>