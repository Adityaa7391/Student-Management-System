<?php
    require('db.php');
    session_start();
    if(isset($_SESSION["username"])) {
        if ($_SESSION['role']=='SuperAdmin')
        {
            header("Location: dashboard1.php");
            exit();
        }
        else if($_SESSION['role']=='Admin')
        {
            header("Location: dashboard.php");
            exit();
        }
       }
    if (isset($_POST['email'])) {
        $email = ($_POST['email']);
        $password = ($_POST['password']);
        if(empty($email)&& empty($password))
        {
            $_SESSION['Message']="Please Enter Both Email and Password!!!";
            header("Location: login.php");
        exit();
        }
        else if(empty($email))
        {
            $_SESSION['Message']="Please Enter Your Email!!!";
            header("Location: login.php");
        exit();
        }
        else if(empty($password))
        {
        $_SESSION['Message']="Please Enter Your Password!!!";
        header("Location: login.php");
        exit();
        }
        // Check user is exist in the database
        $query   = "SELECT * FROM `AdminIncharge` WHERE email='$email'
                     AND password='" .($password) . "'";
        $query1  = "SELECT * FROM `Admin` WHERE email='$email'
        AND password='" .($password) . "'";             
        $result1 = mysqli_query($con, $query);
        $result2 = mysqli_query($con, $query1); 
        $rows1 = mysqli_num_rows($result1);
        $rows2 = mysqli_num_rows($result2);
        if ($rows1 == 1|| $rows2==1) {
            if($rows1==1)
            {
            $sql="SELECT username FROM `AdminIncharge` WHERE email='$email'
            AND password='" . ($password) . "'";
            $result3 = mysqli_query($con, $sql);
            $row=mysqli_fetch_assoc($result3);
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']='SuperAdmin';
            // Redirect to user dashboard page
            header("Location: dashboard1.php");
            exit();
            }
            else
            {
                $sql="SELECT username FROM `Admin` WHERE email='$email'
            AND password='" . ($password) . "'";
            $result3 = mysqli_query($con, $sql);
            $row=mysqli_fetch_assoc($result3);
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']='Admin';
            // Redirect to user dashboard page
            header("Location: dashboard.php");
            exit();
            }
        } else {
            $sql2="SELECT email FROM `AdminIncharge` WHERE email='$email'";
            $sql3="SELECT email FROM `Admin` WHERE email='$email'";
            $result4 = mysqli_query($con, $sql2);
            $result5= mysqli_query($con, $sql3);
            $rows3= mysqli_num_rows($result4);
            $rows4= mysqli_num_rows($result5);
            if($rows3==1||$rows4==1){
            $_SESSION['Message']="Invalid Password!!!";
            header("Location: login.php");
            exit();
            }
            else{
                $_SESSION['Message']="Email Address Not Registered!!!";
            header("Location: login.php");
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
    <form class="form" method="post" action="login.php" name="login">
        <h1 class="login-title">Admin Login</h1>
        <input type="email" class="login-input" name="email" placeholder="Admin Email" />
        <input type="password" class="login-input" name="password" placeholder="Admin Password" id="myInput"/>
        <input type="checkbox" class="login-check" onclick="myFunction()"/>Show Password
        <script>
        function myFunction() {
  var x = document.getElementById("myInput");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>
        <input type="submit" value="Login" name="submit" class="login-button"/>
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
        <a href="Studentlogin.php">Login As Student</a>
</div>
  </form>
</body>
</html>