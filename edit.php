<?php
include 'db.php';

$id = $_GET['id'];

// get old data
$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

// update data
if(isset($_POST['submit'])){
    $title = $_POST['title'];

    $stmt = mysqli_prepare($conn,
        "UPDATE posts SET title=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $title, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
}
?>

<form method="POST">
    <input type="text" name="title"
           value="<?php echo $row['title']; ?>" required>
    <button type="submit" name="submit">Update</button>
</form>