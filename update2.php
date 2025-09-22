<?php
    // Include the database connection file
    require('db.php');
    include("auth_session.php");
    #session_start();
     // Query to select all student data
    $sql = "SELECT name, roll, course, date_of_birth, email, phone, address FROM Student";
    // Execute the query
    $result = mysqli_query($con, $sql);
    echo "<br>";
    echo "<h1 align=center>STUDENT DATA RECORD</h1>";
    // Check if there are any results
    if(mysqli_num_rows($result) > 0) {
        // Output table header
        echo "<table border='1'>";
        echo "<tr><th>Name</th><th>Roll</th><th>Course</th><th>Date of Birth</th><th>Email</th><th>Phone</th><th>Address</th><th>Operation</th></tr>";
        $dashboard="";
        if ($_SESSION['role']=='SuperAdmin')
        {
            $dashboard="dashboard1.php";
           # echo "<a href='$dashboard'>Go To HomePage</a>";
        }
        else if($_SESSION['role']=='Admin')
        {
            $dashboard="dashboard.php";
           # echo "<a href='$dashboard'>Go To HomePage</a>";
        }
        $s=0;
        // Output data of each row
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['roll']."</td>";
            echo "<td>".$row['course']."</td>";
            echo "<td>".$row['date_of_birth']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['phone']."</td>";
            echo "<td>".$row['address']."</td>";
            echo "<td><a href='update1.php?rl=$row[roll]'><button style='background-color:orange; color:white;'>UPDATE</button></a></td>";
            $s=$s+1;
            echo "</tr>";
        }        
        echo "</table>";
        echo "<h4>Total No. Of Students:",$s."</h4>";
        echo "<h4>";
        echo "COURSES:";
        echo " <a href='update3.php?cr=MBA'><button style='background-color:green; color:white;'>MBA </button></a>";
        echo " <a href='update3.php?cr=MCA'><button style='background-color:green; color:white;'>MCA </button></a>";
        echo " <a href='update3.php?cr=BCA'><button style='background-color:green; color:white;'>BCA </button></a>";
        echo " <a href='update3.php?cr=BBA'><button style='background-color:green; color:white;'>BBA </button></a>";
        echo "</h4>";
        echo "<a href='$dashboard'><button style='background-color:blue; color:white;'>BACK TO HOMEPAGE </button></a>";
        } 
?>
<html>
    <head>
    <meta charset="utf-8"/>
    <title>Login</title>
    <link rel="stylesheet" href="style4.css"/>
   <style>
    body{
background-image:url('https://img.freepik.com/free-vector/hand-painted-watercolor-pastel-sky-background_23-2148902771.jpg?size=626&ext=jpg&ga=GA1.1.1224184972.1712102400&semt=sph');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
</head>
<body></body>
</html>