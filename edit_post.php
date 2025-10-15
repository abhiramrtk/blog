<?php
session_start();
include("db.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if post ID exists
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$post_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get post
$query = "SELECT * FROM posts WHERE id='$post_id' AND user_id='$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "You cannot edit this post.";
    exit;
}

$post = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $update = "UPDATE posts SET title='$title', content='$content' WHERE id='$post_id' AND user_id='$user_id'";
    mysqli_query($conn, $update);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="edit_post.css">
</head>
<body>
<h2>Edit Post</h2>
<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']); ?>" required><br>
    <textarea name="content" rows="5" required><?= htmlspecialchars($post['content']); ?></textarea><br>
    <button type="submit">Save Changes</button>
</form>
<p><a href="index.php">Back to home</a></p>
</body>
</html>
