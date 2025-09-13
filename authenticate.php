<?php
session_start();
require_once 'config.php';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: dashboard.php");
                } else {
                    header("Location: index.php?success=Login successful!");
                }
                exit();
            } else {
                header("Location: login.php?error=Invalid username or password");
                exit();
            }
        } else {
            header("Location: login.php?error=Invalid username or password");
            exit();
        }

        
    } else {
        header("Location: login.php?error=Please fill all fields");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
