<?php
//include auth_session.php file on all user panel pages
include("auth_session.php");
if(!($_SESSION['role']=='SuperAdmin'))
{
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - Client area</title>
    <link rel="stylesheet" href="style1.css">
    <style>
    body{
background-image:url('bg_boy1.jpg');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
.form {
    margin: 50px auto;
    width: 300px;
    padding: 30px 25px;
    background: white;
}
h1{
  background-color:indigo;
  color:white;
  padding:10px;
}
* {
  box-sizing: border-box;
}
.column {
  float: left;
  width: 33.33%;
  padding: 5px;
}
.row::after {
  content: "";
  clear: both;
  display: table;
}
.para {
  background-color: lightgrey;
  width: 1500px;
  border: 5px solid black;
  padding: 10px;
  margin: 10x;
  }
</style>
</head>
<body>
  <nav>
    <ul>
      <li><a href="dashboard1.php">Home</a></li>
      <li><a href="abt.php">About</a></li>
      <li><a href="search.php">Search</a></li>
      <li><a href="registration.php">Create New Admin</a></li>
      <li><a href="student.php">Register Student</a></li>
      <li><a href="display.php">View Student Data</a></li>
      <li><a href="update2.php">Update Student Data</a></li>
      <li><a href="del1.php">Delete Student Data</a></li>
      <li><a href="logout.php">Logout</a></li>
      <li class="username"><p><?php 
      echo '<span style="color:white">'.$_SESSION['username']. '</span>';
      echo "</div>";
      ?></p></li>
    </ul>
  </nav>
  <h1 align=center>STUDENT MANAGEMENT SYSTEM</h1>
 <div class="row">
  <div class="column">
    <img src="https://www.yugwarta.com/Encyc/2023/7/6/who-owns-who-the-question-of-ownership-of-aI-over-its-creations_202307061130094592_H@@IGHT_1067_W@@IDTH_1600.jpg" alt="Snow" style="width:100%">
  </div>
  <div class="column">
    <img src="https://fiverr-res.cloudinary.com/images/q_auto,f_auto/gigs/107508764/original/aa1bd873163beebcd1ae61e17e2d02305e6a930a/solve-any-php-html-css-js-mysql-and-oracle-problems.png" alt="Forest" style="width:100%">
  </div>
  <div class="column">
    <img src="https://www.euroschoolindia.com/wp-content/uploads/2023/06/types-of-scholarship-for-students.jpg" alt="Mountains" style="width:100%">
  </div>
</div>
<div class="para">Hello,Everyone Welcome To Student Management System Website Here You Can Perform CRUD Operations Such as Create,Read,Update,Delete As Well As Search Data Of Students And Show Students Result</div>
<div class="form">
         <?php
        echo '<div style="animation: blinker 1s linear infinite;">';
        echo '<p>Hey, <span style="color:red">'.$_SESSION['username']. '</span>!</p>';
      echo "</div>";?>
        <p>You are in SuperAdmin dashboard page.</p>
      </div>
      <style>
  @keyframes blinker{
        50%{
            opacity: 0;
        }  }
    </style>
</body>
</html>
