<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kantipur Daily</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
      background-color: #f4f4f4;
      color: #333;
    }

    /* Header styles */
    .site-header {
      background-color: #1a237e;
      color: #fff;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .site-logo {
      height: 50px;
      border-radius: 4px;
    }

    .title-tagline {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .site-title {
      font-size: 1.5rem;
      margin: 0;
    }

    .tagline {
      font-size: 0.85rem;
      color: #cfd8dc;
      margin-top: 4px;
    }

    /* Navigation */
    .main-nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
      padding: 0;
      margin: 0;
    }

    .main-nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .main-nav a:hover {
      color: #ffcc00;
    }

    /* Responsive (Mobile) */
    @media (max-width: 768px) {
      .site-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .main-nav ul {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }

      .header-left {
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>

  <header class="site-header">
    <div class="header-left">
      <link rel="icon" type="favicon.icon\kantipur.webp" href="favicon.png">

      <img src="uploads/kantipur.webp" alt="Kantipur Daily Logo" class="site-logo">
      <div class="title-tagline">
        <h1 class="site-title">KANTIPUR DAILY</h1>
        <p class="tagline">Without Fear or Favour</p>
      </div>
    </div>

    <nav class="main-nav">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="content.php">Content</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="login.php">Login</a></li>
      </ul>
    </nav>
  </header>

</body>
</html>
