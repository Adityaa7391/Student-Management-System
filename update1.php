<?php
    require('db.php');
    include("auth_session.php");
    #session_start();
    $roll='';
if(isset($_GET['rl'])){
$roll= $_GET['rl'];
}
else
{
   #exit();
}
$data = "SELECT name, roll, course, date_of_birth, email, phone, address FROM Student WHERE roll='$roll'";
$data2=mysqli_query($con,$data);
$total=mysqli_num_rows($data2);
$res=mysqli_fetch_assoc($data2);
#$name=$res['name'];
    if (isset($_POST['name'])) {
        // Insert data into students table
        $name = stripslashes($_POST['name']);
        $rol = stripslashes($_POST['roll']);
        $course = stripslashes($_POST['course']);
        $date_of_birth = stripslashes($_POST['dateofbirth']);
        $email = stripslashes($_POST['email']);
        $phone = stripslashes($_POST['phone']);
        $address =stripslashes($_POST['address']);

        $sql = "UPDATE Student SET name = '$name',course = '$course',date_of_birth =' $date_of_birth',email = '$email',phone = '$phone',address ='$address' WHERE roll='$rol'";
        $result   = mysqli_query($con, $sql);
            if ($result) {
                $_SESSION['id']=TRUE;
                header("location:update1.php");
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
    <form class="form" action="update1.php" method="post">
    <h2>Update Student Details</h2>
        <label>Name:</label>
        <input type="text" class="name" name="name" placeholder="Name" value="<?php echo isset($res['name'])? htmlspecialchars($res['name']): ''; ?>"required ><br>
        <label>Roll:</label>
        <input type="text"class="Roll"  name="roll" placeholder="Roll" value="<?php echo isset($res['roll'])? htmlspecialchars($res['roll']): ''; ?>" required readonly><br>
        <label>Course:</label>
        <input type="text"class="Course"  name="course" placeholder="Course" value="<?php echo isset($res['course'])? htmlspecialchars($res['course']): '';?>" required><br>
        <label>Date Of Birth:</label>
        <input type="date" class="dob"  name="dateofbirth" placeholder="DOB" value="<?php echo isset($res['date_of_birth'])? htmlspecialchars($res['date_of_birth']): '';?>" required><br>
        <label>Email:</label>
        <input type="email" class="email" name="email" placeholder="Email" value="<?php echo isset($res['email'])? htmlspecialchars($res['email']): '';?>" required><br>
        <label>Phone Number:</label>
        <input type="tel" class="Number" name="phone" placeholder="Phone Number" value="<?php echo isset($res['phone'])? htmlspecialchars($res['phone']): ''; ?>" required><br>
        <label>Address:</label>
        <textarea name="address"><?php echo isset($res['address'])? htmlspecialchars($res['address']): '';?></textarea><br>
        <input type="submit" value="Update">
        <?php
        echo "<br>";
        echo '<div style="text-align:center;">';
#'<div class="dashboard-link";">';
$dashboard="";
if ($_SESSION['role']=='SuperAdmin')
{
   $dashboard="update2.php";
   echo "<a href='$dashboard'>BACK</a>";
}
else if($_SESSION['role']=='Admin')
{
   $dashboard="update2.php";
   echo "<a href='$dashboard'>BACK</a>";
}
echo "</div>";
?>
 </form>
<?php
if(isset($_SESSION['id'])){
    echo '<div class="message success">';
    echo 'Student Record Updated Successfully!!!';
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