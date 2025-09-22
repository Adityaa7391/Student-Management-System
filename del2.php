<?php
    require("db.php");
    include("auth_session.php");
#session_start();
        // Prepare a delete statement Use Of Get Statement
    $Roll=$_GET['rl'];
     $sql = "DELETE FROM Student WHERE roll= $Roll";
    // Attempt to execute the delete statement
    if (mysqli_query($con, $sql)) {
        $_SESSION['message']='Delete';
        header("Location: del1.php");
        exit();
     } 
     else {
        header("Location: del1.php");
        exit();
        }
?>
