<?php
include "config.php"?>
<!DOCTYPE html>
<html><head>
    <title>Blog Posts</title>
     <link rel="stylesheet" href="assests\blog.css">
</head>
<h1>Blog Posts</h1>
<nav>
      <a href="index.php">Home</a>|
      <a href="blog.php">Blog</a>|
      <a href="admin1.php">Admin Panel</a>
</nav>
<hr>
<?php
$sql="SELECT id ,title,content,created_at FROM posts ORDER BY create_at DESC";
$result =$conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo"<h2>". $row["title"] ."</h2>";
        echo "<p>". $row["content"] ."</p";
        echo "<small> Posted On:". $row["created_at"] ."</small>";
        echo "<hr>";
        echo"</div";
    }
} else {
    echo "<p> No posts found.</p>";
}
$conn->close();
?>
</body>
</html>