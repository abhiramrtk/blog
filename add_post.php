<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO posts (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <link rel="stylesheet" href="add_post.css">
</head>
<body>
<h2>New Post</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Post title" required><br>
    <textarea name="content" placeholder="Write your post here..." rows="5" required></textarea><br>
    <button type="submit">Publish</button>
</form>
<p><a href="index.php">Back to home</a></p>
</body>
</html>
