<a href="add.php">Add New Post</a><br><br>

<?php
include 'db.php';

$stmt = mysqli_prepare($conn, "SELECT * FROM posts");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while($row = mysqli_fetch_assoc($result)){
    echo $row['title']." ";
    echo "<a href='edit.php?id=".$row['id']."'>Edit</a> ";
    echo "<a href='delete.php?id=".$row['id']."'>Delete</a><br>";
}
?>