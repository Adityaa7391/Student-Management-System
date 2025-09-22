<?php
 include("auth_session.php");
    require('db.php');
   # session_start();
    // When form submitted, insert values into the database.

    if (isset($_POST['username'])) {
        $username = stripslashes($_POST['username']);
        $email    = stripslashes($_POST['email']);
        $password = stripslashes($_POST['password']);
        $query    = "INSERT into admin (username,email,password)
                     VALUES ('$username', '$email', '$password')";
        try{
        $result   = mysqli_query($con, $query);
        }
        catch (Exception $mysqli_sql_exception)
        {
            mysqli_close($con);
            $_SESSION['dup_entry']=TRUE;
            $_SESSION['user']=$username;
            $_SESSION['pass']=$password;
            header("Location:registration.php");
            exit();
        }
        if ($result) {
            $_SESSION['id']=TRUE;
            header("location:registration.php");
            exit();
        } 
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css"/>
    <style>
    body{
background-image:url('https://accounts.kojworld.com/Resources/Images/kojworld%20login%20bg%20image.jpg');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
</style>
</head>
<body>
    <form class="form" action="registration.php" method="post">
        <h1 class="login-title">Registration</h1>
        <input type="text" class="login-input" name="username" placeholder="Username" value="<?php if(isset($_SESSION['user'])){ echo $_SESSION['user'];}?>" required/>
        <input type="email" class="login-input" name="email" placeholder="Email Adress" required>
        <input type="password" class="login-input" name="password" placeholder="Password" id="myInput" value= "<?php if(isset($_SESSION['pass'])){ echo $_SESSION['pass'];}?>" required/>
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
         <input type="submit" name="submit" value="Register" class="login-button">
        <?php
if(isset($_SESSION['dup_entry'])){
    echo '<div style="text-align:center;">';
    echo '<div style="animation: blinker 1s linear infinite;">';
echo '<span style="color:red"><br>The Email Address is Already Taken!!! <br></span>';
echo "</div>";
echo "</div>";
#session_destroy();
unset($_SESSION['dup_entry']);
}
if(isset($_SESSION['id'])){
    echo '<div style="text-align:center;">';
    echo '<div style="animation: blinker 1s linear infinite;">';
    echo '<span style="color:green"><br>Registered Successfully!!! <br></span>';
    echo "</div>";
    echo "</div>";
    # session_destroy();
    unset($_SESSION['id']);
}
?>
 <?php
         echo '<div style="text-align:center;">';
         echo "<br>";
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
<style>
    @keyframes blinker{
        50%{
            opacity: 0;
        }  }
    </style>
      </form>
</body>
</html>