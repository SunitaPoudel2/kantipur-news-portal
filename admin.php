<?php
include "config.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="assests/admin.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2>Kantipur Daily</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="admin.php"> Manage Blog Posts</a></li>
            <li><a href="manageuser.php"> Manage Users</a></li>
            <li><a href="registeradmin.php"> Register New user</a></li>
            <li><a href="logout.php"> Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>Manage Blog Posts</h1>
        <h2>Add New Post</h2>
        <form action="create.php" method="POST">
            <p>
                <label>Title:</label><br>
                <input type="text" name="title" required>
            </p>
            <p>
                <label>Content:</label><br>
                <textarea name="content" required rows="5"></textarea>
            </p>
            <p>
                <input type="submit" value="Create Post">
            </p>
        </form>

        <h2>Existing Posts</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php
            $sql = "SELECT id, title, content, created_at FROM posts ORDER BY created_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                    echo "<td>" . htmlspecialchars(substr($row["content"], 0, 50)) . "...</td>";
                    echo "<td>" . $row["created_at"] . "</td>";
                    echo "<td>";
                    echo "<a href='edit.php?id=" . $row["id"] . "'>Edit</a> | ";
                    echo "<a href='delete.php?id=" . $row["id"] . "' onclick='return confirm(\"Delete this post?\")'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No posts found</td></tr>";
            }
            ?>
        </table>
        <?php $conn->close(); ?>
    </main>
</div>
</body>
</html>
