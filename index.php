<<<<<<< HEAD
<?php
echo "Hello ApexPlanet!";
=======
<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

include 'config.php';

$result = mysqli_query($conn,"SELECT * FROM posts");
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<a href="add.php">Add Post</a> |
<a href="logout.php">Logout</a>

<hr>

<h2>All Posts</h2>

<?php
while($row = mysqli_fetch_assoc($result))
{
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['content']."</p>";

    echo "<a href='edit.php?id=".$row['id']."'>Edit</a>";
    echo " | ";
    echo "<a href='delete.php?id=".$row['id']."'>Delete</a>";

    echo "<hr>";
}
>>>>>>> 3800040 (Initial commit)
?>