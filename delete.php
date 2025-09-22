<?php
    require("db.php");
    session_start();
    if (isset($_POST['Roll'])) {
        $Roll =  stripslashes($_POST['Roll']);

        // Prepare a delete statement
        $query = "SELECT * FROM Student WHERE roll=$Roll";
        $result = mysqli_query($con, $query);

        // Check if a matching record exists
        if(mysqli_num_rows($result) >= 1) {
            $sql = "DELETE FROM Student WHERE roll= $Roll";

            // Attempt to execute the delete statement
            if (mysqli_query($con, $sql)) {
                $_SESSION['message'] = TRUE;
                header("Location: delete.php");
                exit();
    
            } else {
                $_SESSION['message'] = FALSE;
                header("Location: delete.php");
                exit();
    
            }
        } else {
            $_SESSION['Message'] = TRUE;
        }

        // Redirect to the delete.php page
        header("Location: delete.php");
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Student Record</title>
    <link rel="stylesheet" href="style7.css"/>
    <style>
    </style>
</head>
<body>
    <div class="container">
        <h2 align="center">Delete Record</h2>
        <form class="form" action="" method="post">
            <label for="Roll">Enter Student Roll:</label>
            <input type="text" id="Roll" name="Roll" placeholder="Roll Number">
            <button type="submit">Delete</button>
        </form>
        <div class="message">
            <?php
            if(isset($_SESSION['Message'])) {
                echo '<div style="animation: blinker 1s linear infinite;">';
                echo '<span>Roll Number Does Not Exist!!!</span>';
                echo "</div>";
                unset($_SESSION['Message']);    
            } else if(isset($_SESSION['message'])) {
                echo '<div style="animation: blinker 1s linear infinite;">';
                echo '<span>Record Deleted Successfully!!!</span>';
                echo "</div>";
                unset($_SESSION['message']);
            }
            ?>
        </div>
        <div class="link">
        <?php
            #echo "<br><br>";
            echo '<div style="text-align:center;">';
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
            echo '</div>';
            
        ?>
        </div>
    </div>
</body>
</html>