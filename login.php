<!DOCTYPE html>
<html>
<head>
    <title>Login -Kantipur Daily</title>
    <style>
      
     
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
    }

    .container {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 60px 80px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-align: center;
    }

    h2 {
        margin-bottom: 30px;
        font-size: 30px;
        color: #2c3e50;
        font-weight: 700;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 16px 18px;
        margin-bottom: 25px;
        font-size: 15px;
        border: none;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.6);
        color: #333;
        box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    input:focus {
        outline: none;
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(100, 149, 237, 0.2);
    }

    button {
        width: 100%;
        padding: 14px;
        background-color: #2e86de;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #0e0373ff;
    }

    .error,
    .success {
        font-size: 15px;
        margin-bottom: 20px;
        padding: 12px;
        border-radius: 10px;
        text-align: center;
    }

    .error {
        background-color: #fddede;
        color: #b00000;
        border: 1px solid #b00000;
    }

    .success {
        background-color: #d6f5d6;
        color: #2a7f2a;
        border: 1px solid #2a7f2a;
    }

    p {
        margin-top: 25px;
        font-size: 15px;
        color: #555;
    }

    p a {
        color: #2e86de;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    p a:hover {
        color: #0e0373ff;
        text-decoration: underline;
    }
</style>

</head>
<body>
    <div class="container">
        <h2>Login to Your Account</h2>
       
        <?php 
        if(isset($_GET['error'])){
            echo"<div class='error'>" .htmlspecialchars($_GET["error"])."</div>";

        }
        if(isset($_GET["success"])){
            echo "<div class='sucess'>".htmlspecialchars($_GET["success"])."</div>";
        }
        ?>
        <form action="authenticate.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p><a href="index.php">Back to Home</a> | <a href="register.php">Create Account</a></p>
    </div>
</body>
</html>