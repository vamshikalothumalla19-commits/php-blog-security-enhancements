<?php
include 'db.php';

if(isset($_POST['submit'])){

    $title = htmlspecialchars($_POST['title']);

    $stmt = mysqli_prepare($conn, "INSERT INTO posts(title) VALUES(?)");
    mysqli_stmt_bind_param($stmt, "s", $title);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit();
}
?>

<form method="POST">
    <input type="text" name="title" placeholder="Enter title" required>
    <button type="submit" name="submit">Add Post</button>
</form>