<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $opinion_id = $_POST["opinion_id"];
    $username = $_POST["username"];
    $comment = $_POST["comment"];

    $stmt = $conn->prepare("INSERT INTO comments (opinion_id, username, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $opinion_id, $username, $comment);
    $stmt->execute();

    header("Location: index.php?success=Comment added successfully");
    exit();
} else {
    header("Location: index.php?error=Invalid request");
    exit();
}
