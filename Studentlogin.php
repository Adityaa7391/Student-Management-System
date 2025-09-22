<?php
    require('db.php');
    session_start();
    if(isset($_SESSION["username"])) {
        header("Location: dashboard1.php");
        exit();
    }
    if (isset($_POST['Roll'])) {
        $roll = ($_POST['Roll']);
        $date_of_birth = ($_POST['DOB']);
        if(empty($roll)&& empty($date_of_birth ))
        {
            $_SESSION['Message']="Please Enter Both Roll and Date Of Birth!!!";
            header("Location: Studentlogin.php");
        exit();
        }
        else if(empty($roll))
        {
            $_SESSION['Message']="Please Enter Your Roll!!!";
            header("Location: Studentlogin.php");
        exit();
        }
        else if(empty($date_of_birth))
        {
        $_SESSION['Message']="Please Enter Your Date Of Birth!!!";
        header("Location: Studentlogin.php");
        exit();
        }
        $query   = "SELECT * FROM Student WHERE roll='$roll'
                     AND date_of_birth='$date_of_birth'";   
        $result1 = mysqli_query($con, $query);
        $rows1 = mysqli_num_rows($result1);
        if ($rows1 == 1) {
            $_SESSION['roll'] = $roll;
            header("Location: Marks.php");
            exit();
            }
         else {
            $sql2="SELECT * FROM `Student` WHERE roll='$roll'";
            $result4 = mysqli_query($con, $sql2);
            $rows3= mysqli_num_rows($result4);
            if($rows3==1){
            $_SESSION['Message']="Invalid Date Of Birth!!!";
            header("Location: Studentlogin.php");
            exit();
            }
            else{
                $_SESSION['Message']="Roll Number Does Not Exist!!!";
            header("Location: Studentlogin.php");
            exit();
            }
        }
    } 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Login</title>
    <link rel="stylesheet" href="style.css"/>
   <style>
    body{
background-image:url('https://wallpapercave.com/wp/wp2940007.png');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
</style>

</head>
<body>
    <form class="form" method="post" action="Studentlogin.php" name="login">
        <h1 class="login-title">Student Login</h1>
        <input type="Roll" class="login-input" name="Roll" placeholder="Student Roll" />
        <input type="Date" class="login-input" name="DOB" placeholder="Student Date_Of_Birth" id="myInput"/>
       
        <input type="submit" value="Show Result" name="submit" class="login-button"/>
        <?php
    if(isset($_SESSION['Message'])) {
        echo '<div style="text-align:center;">';
    echo '<div style="animation: blinker 1s linear infinite;">';
    echo '<span style="color:red"><br>' . $_SESSION['Message'] . '</span><br><br>';
    echo "</div>";
    echo "</div>";
    session_unset();
    session_destroy();
}
?>
<style>
    @keyframes blinker{
        50%{
            opacity: 0;
        }
    }
    </style>
        <div style="text-align:center;">
        <a href="login.php">Login As Admin</a>
</div>
  </form>
</body>
</html>