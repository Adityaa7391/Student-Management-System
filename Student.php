
<?php
    require('db.php');
    include("auth_session.php");
    #session_start();
   if (isset($_POST['name'])) {
        // Insert data into students table
        $name = stripslashes($_POST['name']);
        $roll = stripslashes($_POST['roll']);
        $course = stripslashes($_POST['course']);
        $date_of_birth = stripslashes($_POST['dateofbirth']);
        $email = stripslashes($_POST['email']);
        $phone = stripslashes($_POST['phone']);
        $address =stripslashes($_POST['address']);

        $sql = "INSERT INTO Student (name, roll, course, date_of_birth,email, phone, address) VALUES ('$name', '$roll', '$course', '$date_of_birth','$email', '$phone', '$address')";

        try{
            $result   = mysqli_query($con, $sql);
            }
            catch (Exception $mysqli_sql_exception)
            {
                mysqli_close($con);
                $_SESSION['dup_entry']=TRUE;
                $_SESSION['user']=$name;
                $_SESSION['course']=$course;
                header("Location:Student.php");
                exit();
            }
            if ($result) {
                $_SESSION['id']=TRUE;
                header("location:Student.php");
                exit();
            } else {
                echo "<div class='form'>
                      <h3>Required fields are missing.</h3><br/>
                      <p class='link'>Click here to <a href='registration.php'>registration</a> again.</p>
                      </div>";
                      exit();
            }
        }
    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form and Data</title>
    <link rel="stylesheet" href="style2.css"/>
    <style>
    body{
background-image:url('https://wallpapercave.com/wp/wp2747987.jpg');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
</style>
</head>
<body> 
    <form class="form" action="Student.php" method="post">
    <h2>Student Form</h2>
        <label>Name:</label>
        <input type="text" class="name" name="name" placeholder="Name" required ><br>
        <label>Roll:</label>
        <input type="text"class="Roll"  name="roll" placeholder="Roll" required><br>
        <label>Course:</label>
        <input type="text"class="Course"  name="course" placeholder="Course"><br>
        <label>Date Of Birth:</label>
        <input type="date" class="dob"  name="dateofbirth" placeholder="DOB"><br>
        <label>Email:</label>
        <input type="email" class="email" name="email" placeholder="Email" required><br>
        <label>Phone Number:</label>
        <input type="tel" class="Number" name="phone" placeholder="Phone Number" required><br>
        <label>Address:</label>
        <textarea name="address"></textarea><br>
        <input type="submit" value="Submit">
        <?php
        echo "<br>";
        echo '<div style="text-align:center;">';
#'<div class="dashboard-link";">';
$dashboard="";
if ($_SESSION['role']=='SuperAdmin')
{
   $dashboard="dashboard1.php";
   echo "<a href='$dashboard'>Go To HomePage</a>";
}
else if($_SESSION['role']=='Admin')
{
   $dashboard="dashboard.php";
   echo "<a href='$dashboard'>Go To HomePage</a>";
}
echo "</div>";


?>
    </form>

    <?php
    if(isset($_SESSION['dup_entry'])){
        echo '<div class="message error">';
        echo 'Roll Number Is Already Being Allotted';
        echo '</div>';
        unset($_SESSION['dup_entry']);
}
if(isset($_SESSION['id'])){
    echo '<div class="message success">';
    echo 'Student Registered Successfully!!!';
  #  echo '<p class="link"><a href="login.php">Click to Login</a></p>';
    echo '</div>';
    unset($_SESSION['id']);
}
?>
<div class="dashboard-link">
</div>
<style>
    @keyframes blinker{
        50%{
            opacity: 0;
        }
    }
    </style>
</body>
</html>