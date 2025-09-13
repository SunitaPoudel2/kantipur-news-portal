<?php
include "config.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Post Creation Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background:   linear-gradient(135deg, #c9d6ff, #e2e2e2);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .message-box {
            background-color: rgba(255, 255, 255, 0.95);
            color: #2c3e50;
            padding: 60px 80px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            max-width: 600px;
        }

        .message-box h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .message-box h1.success {
            color: #041036ff;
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
            background-color: #0e0373ff;;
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
        if ($_POST) {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $sql = "INSERT INTO posts (title, content) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $title, $content);

            if ($stmt->execute()) {
                echo "<h1 class='success'>Success!</h1>";
                echo "<p>Your new blog post was created successfully.</p>";
                echo "<a href='admin.php'>⬅ Back to Admin Panel</a>";
            } else {
                echo "<h1 class='error'>Error!</h1>";
                echo "<p>Something went wrong: " . $stmt->error . "</p>";
                echo "<a href='admin.php'>⬅ Back to Admin Panel</a>";
            }

            $stmt->close();
        } else {
            echo "<h1 class='error'>No Data Received</h1>";
            echo "<p>Please submit the form first.</p>";
            echo "<a href='admin.php'>⬅ Back to Admin Panel</a>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
