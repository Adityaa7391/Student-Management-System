<?php
// Establishing a connection to the database
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "studentmanagement"; // Remove extra space here

$con= mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to create the AdminIncharge table
$sql1 = "CREATE TABLE AdminIncharge (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Password VARCHAR(255) NOT NULL
)";

if (mysqli_query($con, $sql1)) {
    echo "Table AdminIncharge created successfully<br>";
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}

// SQL query to create the Admin table
$sql2 = "CREATE TABLE Admin (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Password VARCHAR(255) NOT NULL
)";

if (mysqli_query($con, $sql2)) {
    echo "Table Admin created successfully<br>";
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}

$sql3="CREATE TABLE Student ( 
    Name VARCHAR(50) NOT NULL,
    Roll VARCHAR(20) PRIMARY KEY,
    course VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255)
)";
if (mysqli_query($con, $sql3)) {
    echo "Table Admin created successfully<br>";
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}
$sql4="CREATE TABLE Results(
    roll VARCHAR(20),
    paper1 INT,
    paper2 INT,
    paper3 INT,
    paper4 INT,
    paper5 INT,
    FOREIGN KEY (roll) REFERENCES Student(roll)
)";
if (mysqli_query($con, $sql4)) {
    echo "Table Admin created successfully<br>";
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}
#
#mysqli_close($conn);
?>