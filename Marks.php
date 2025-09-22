<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php
require('db.php');
include("auth_session2.php");
#session_start();
$roll=$_SESSION['roll'];
// Query to select all student data
#$sql = "SELECT name,roll,course,paper1,paper2,paper3,paper4,paper5 FROM Result WHERE roll='$roll'";
$sql = "SELECT Results.*, Student.name,Student.course FROM Results INNER JOIN Student ON Results.roll= Student.roll WHERE Results.roll = '$roll'";
$result = mysqli_query($con, $sql);
if($row = mysqli_fetch_assoc($result))
{
    echo "<br>";
    echo "<h1 align=center>STUDENT RESULT</h1>";
// Display student details in a table
echo "<h2>Student Details</h2>";
echo "<table>";
echo "<tr><th>Attribute</th><th>Details</th></tr>";
echo "<tr><td>Name</td><td>".$row['name']."</td></tr>";
echo "<tr><td>Roll Number</td><td>".$row['roll']."</td></tr>";
echo "<tr><td>Course</td><td>".$row['course']."</td></tr>";
echo "<tr><td colspan='2'><h3>Marks</h3></td></tr>";
echo "<tr><td>Paper 1</td><td>".$row['paper1']."</td></tr>";
echo "<tr><td>Paper 2</td><td>".$row['paper2']."</td></tr>";
echo "<tr><td>Paper 3</td><td>".$row['paper3']."</td></tr>";
echo "<tr><td>Paper 4</td><td>".$row['paper4']."</td></tr>";


echo "<tr><td>Paper 5</td><td>".$row['paper5']."</td></tr>";
echo "</table>";
}
else{
    echo "<h2>Your Result is Not Declared</h2>";
}
echo "<br><a href='logout2.php'><button style='background-color:blue; color:white;'>BACK</button></a>";
?>
</body>
</html>