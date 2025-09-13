<?php
include 'config.php';

// Example stats queries (you can adjust or add your own)
$total_posts = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assests/admin.css">
    <style>
        .dashboard {
            padding: 30px;
        }
        .dashboard h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 36px;
            text-align: center;
        }
        .cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 250px;
            text-align: center;
            transition: transform 0.2s ease;
            cursor: default;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }
        .card h2 {
            font-size: 48px;
            margin-bottom: 10px;
            color: #0e0373ff;
        }
        .card p {
            font-size: 18px;
            color: #555;
        }
        .quick-links {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }
        .quick-links a {
            background-color: #0e0373ff;
            color: white;
            padding: 14px 28px;
            margin: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 18px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .quick-links a:hover {
            background-color: #0e0373ff;
        }
    </style>
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2> Hello,Admin </h2>
        <ul>
            <li><a href="dashboard.php"> Dashboard</a></li>
            <li><a href="admin.php"> Manage Blog Posts</a></li>
            <li><a href="manageuser.php"> Manage Users</a></li>
            <li><a href="registeradmin.php"> Register New User</a></li>
            <li><a href="logout.php"> Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="dashboard">
            <h1>Welcome to Kantipur Daily!</h1>

            <div class="cards">
                <div class="card">
                    <h2><?php echo $total_posts; ?></h2>
                    <p>Total Blog Posts</p>
                </div>
                <div class="card">
                    <h2><?php echo $total_users; ?></h2>
                    <p>Registered Users</p>
                </div>
                <!-- Add more cards here if needed -->
            </div>

            <div class="quick-links">
                <a href="admin.php">Manage Posts</a>
              
                <a href="registeradmin.php">Add user</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>
