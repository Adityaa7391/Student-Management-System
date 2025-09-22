 <?php
        require('db.php');
        session_start();
        // Check if a search query is provided
        if(isset($_POST['query'])) {
            // Get the search query
            $query = stripslashes($_POST['query']);

            // Perform the search query (example: searching by student name)
            $sql = "SELECT * FROM Student WHERE roll=$query";
            $result = mysqli_query($con, $sql);

            // Display search results
            if(mysqli_num_rows($result) > 0) {
                echo "<h2>Search Results:</h2>";
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<p>Name: " . $row['name'] . ", Roll Number: " . $row['roll'] . "</p>";
                    // Add more information as needed
                }
            } else {
                echo "<p>No results found.</p>";
            }
        }
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Search Student - Client area</title>
    <link rel="stylesheet" href="style.css" />
    <style>
    body{
background-image:url('https://img.freepik.com/free-vector/hand-painted-watercolor-pastel-sky-background_23-2148902771.jpg?size=626&ext=jpg&ga=GA1.1.1224184972.1712102400&semt=sph');
background-repeat:no repeat;
background-attachment:fixed;
background-size:cover;
}
</style>
</style>
</head>
<body>
    <nav>
        <ul>
            <!-- Your navigation links -->
        </ul>
    </nav>

    <div class="search-form">
    <h2 align=center>Search Student</h2>
        <form class="form" action="" method="post">
            <label for="searchQuery">Search Student:</label>
            <input type="text" id="query" name="query" placeholder="Enter roll number">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="container">
   </div>
   <div class="link">
   <?php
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
#echo "</div>";


?>
</div>
</body>
</html>