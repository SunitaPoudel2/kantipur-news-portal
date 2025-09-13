<?php
include 'config.php';

// Get post ID from URL and validate
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_POST) {
    // Update post on form submission
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "UPDATE posts SET title=?, content=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $title, $content, $post_id);

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Edit Post Status</title>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
                color: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .message-box {
                background-color: rgba(255, 255, 255, 0.95);
                color: #0e0373ff;
                padding: 60px 80px;
                border-radius: 15px;
                text-align: center;
                box-shadow: #0e0373ff;
                max-width: 600px;
            }
            .message-box h1 {
                font-size: 42px;
                margin-bottom: 20px;
            }
            .message-box h1.success {
                color: #0e0373ff;
            }
            .message-box h1.error {
                color: #e74c3c;
            }
            .message-box p {
                font-size: 22px;
                margin-bottom: 30px;
            }
            .message-box a {
                display: inline-block;
                padding: 15px 30px;
                font-size: 18px;
                background-color: #0e0373ff;
                color: #fff;
                border-radius: 8px;
                text-decoration: none;
                transition: background-color 0.3s ease;
            }
            .message-box a:hover {
                background-color: #0e0373ff;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
    <?php

    if ($stmt->execute()) {
        echo "<h1 class='success'>Success!</h1>";
        echo "<p>Post updated successfully!</p>";
    } else {
        echo "<h1 class='error'>Error!</h1>";
        echo "<p>Error: " . $stmt->error . "</p>";
    }
    echo '<a href="admin.php">⬅ Back to Admin Panel</a>';
    ?>
        </div>
    </body>
    </html>
    <?php
    $stmt->close();
} else {
    // Show form with current post data
    $sql = "SELECT title, content FROM posts WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Edit Post</title>
            <style>
                body {
                    font-family: 'Segoe UI', sans-serif;
                      background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
                    background-color: #f4f6f9;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .form-container {
                    background: white;
                    padding: 40px 50px;
                    border-radius: 12px;
                    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                    width: 100%;
                    max-width: 700px;
                }
                h1 {
                    color: #2c3e50;
                    margin-bottom: 25px;
                    text-align: center;
                    font-size: 36px;
                }
                label {
                    font-weight: 600;
                    font-size: 18px;
                }
                input[type="text"],
                textarea {
                    width: 100%;
                    padding: 12px;
                    margin-top: 8px;
                    margin-bottom: 20px;
                    font-size: 16px;
                    border: 1px solid #ccc;
                    border-radius: 8px;
                    resize: vertical;
                }
                input[type="submit"],
                a.button-link {
                    background-color:#0e0373ff;
                    color: white;
                    padding: 14px 28px;
                    font-size: 18px;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    text-decoration: none;
                    display: inline-block;
                    margin-right: 15px;
                    transition: background-color 0.3s ease;
                }
                input[type="submit"]:hover,
                a.button-link:hover {
                    background-color: #0e0373ff;
                }
                .actions {
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="form-container">
                <h1>Edit Post</h1>
                <form action="edit.php?id=<?php echo $post_id; ?>" method="POST">
                    <label for="title">Title:</label><br>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>

                    <label for="content">Content:</label><br>
                    <textarea id="content" name="content" rows="8" required><?php echo htmlspecialchars($row['content']); ?></textarea>

                    <div class="actions">
                        <input type="submit" value="Update Post">
                        <a href="admin.php" class="button-link">Cancel</a>
                    </div>
                </form>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "<p style='text-align:center; font-family:Segoe UI, sans-serif; margin-top:50px; font-size:20px; color:#e74c3c;'>Post not found.</p>";
        echo "<p style='text-align:center;'><a href='admin.php' style='font-size:18px; color:#2980b9; text-decoration:none;'>⬅ Back to Admin Panel</a></p>";
    }
    $stmt->close();
}

$conn->close();
?>
