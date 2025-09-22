<?php
include("auth_session.php");
$dashboard="";
if ($_SESSION['role']=='SuperAdmin')
{
    $dashboard="dashboard1.php";
}
else if($_SESSION['role']=='Admin')
{
    $dashboard="dashboard.php";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>About Developer</title>
    <style>
         body{
background-image:url('https://www.pixel4k.com/wp-content/uploads/2018/03/Colorful%20Flowers%20Dark%20Background951169959.jpg');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: lightblue;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
        }
        .left-section {
            flex: 1;
            padding-right: 20px;
        }
        .right-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .profile {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .profile img {
            width: 150px;
            height: 250px;
            border-radius: 10px;
            margin-right: 20px;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <h1>About Developer:</h1>
                <h2 style="color:red;">Name: Aditya Raj</h2>
                <h3 style="color:green;">Contact: adityarajputdbapatna@gmail.com</h3>
                <h3 style="color:purple;">Bio: Coder,Debugger,Developer</h3>
                <?php
                echo "<br><br><a href='$dashboard'><button style='background-color:blue; color:white;'>BACK TO HOMEPAGE </button></a>";
                ?>
        </div>
        <div class="right-section">
            <div class="profile">
                <img src="dev.jpg" alt="Your Photo">
            </div>
        </div>
    </div>
</body>
</html>