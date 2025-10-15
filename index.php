<?php
session_start();
include("db.php");

$query = "SELECT posts.*, users.username 
          FROM posts 
          JOIN users ON posts.user_id = users.id 
          ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <h1>Blog</h1>
    <?php if (isset($_SESSION['username'])): ?>
        <p>Welcome, <?= $_SESSION['username']; ?> | 
           <a href="add_post.php">Add Post</a> | 
           <a href="logout.php">Logout</a></p>
    <?php else: ?>
        <p><a href="login.php">Login</a> | 
           <a href="register.php">Register</a></p>
    <?php endif; ?>

    <div class="posts">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="post">
            <h2><?= htmlspecialchars($row['title']); ?></h2>
            <p><?= nl2br(htmlspecialchars($row['content'])); ?></p>
            <p class="meta">
                Posted by <?= htmlspecialchars($row['username']); ?> 
                on <?= $row['created_at']; ?>
            </p>

            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
                <a href="edit_post.php?id=<?= $row['id']; ?>">Edit</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
    </div>


</body>
</html>
