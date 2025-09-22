<?php
// Establishing a connection to the database
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "studentmanagement"; // Remove extra space here

$con = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>