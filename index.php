<?php include 'includes/header.php';
include 'config.php' ?>
<!DOCTYPE html>
<html lang="en">
  
<head>
  <meta charset="UTF-8">
  <title>Welcome | Kantipur Daily</title>
  
  <link rel="stylesheet" href="assests/index.css">
</head>
<body>
  <main class="home-content">
    <main class="layout">

      <!-- Left Column -->
      <section class="left-news">
        <a href="content.php" class="small-news-link">
          <div class="small-news">
            <div class="news-image">
              <img src="uploads\download crisis.jpg" alt="Madhesh Crisis">
              <div class="image-text">Disaster Crisis Zone</div>
            </div>
            <h4>Cabinet declares Madhesh Province a disaster crisis zone</h4>
            <p class="author">By Post Report</p>
            <p>Decision follows severe drought and water scarcity in all eight districts.</p>
          </div>
        </a>

        <a href="content.php" class="small-news-link">
          <div class="small-news">
            <div class="news-image">
              <img src="uploads\thumbjudicary.jpg" alt="Voting Rights">
              <div class="image-text">Voting for Expats</div>
            </div>
            <h4>Judiciary reminds poll body to ensure voting rights for expats</h4>
            <p class="author">By Binod Ghimire</p>
            <p>As 2027 vote looms, officials divided on inclusion of Nepalis abroad.</p>
          </div>
        </a>

        <a href="content.php" class="small-news-link">
          <div class="small-news">
            <div class="news-image">
              <img src="uploads\download nepal india.jpg" alt="Border Talks">
              <div class="image-text">Border Dialogue</div>
            </div>
            <h4>Nepal, India home secretaries discuss border issues</h4>
            <p class="author">By Post Report</p>
            <p>Meeting includes discussions on extradition, border security and aid.</p>
          </div>
        </a>

        <!-- Recent Reviews -->
        <div class="recent-reviews">
          <h3>Recent Reviews</h3>
          <a href="content.php" class="review-box">
            <img src="uploads\imagesreviwe 1.jpg" alt="Review 1">
            <div class="review-text">"Insightful political review of the week."</div>
          </a>
          <a href="content.php" class="review-box">
            <img src="uploads\download (1)crisis.jpg" alt="Review 2">
            <div class="review-text">"Crisis management strategies in provinces."</div>
          </a>
        </div>
      </section>

      <!-- Main News -->
      <section class="main-news">
        <img src="uploads\download.jpg" alt="Main News Image">
        <h2>Nepal’s foreign trade hits Rs2 trillion, driven by edible oil re-export boom</h2>
        <p class="author">By Krishana Prasain</p>
        <p>After India’s policy changes on oil imports, such trade expected to take a bit hit.
          This growth is attributed to the re-export of refined soybean and sunflower oils, processed from imported crude oils, primarily to India</p>
        <a href="content.php" class="btn">Read More</a>
<img src="uploads\GOLD.jpg" alt="Main News Image">
        <h2>Gold price jumps to Rs 197,600 per tola.</h2>
        <p class="author">By Krishana Prasain</p>
        <p>Gold prices in Nepal jumped by Rs 2,100 in a single day on Wednesday, according to the Federation of Nepal Gold and Silver Dealers’ Association. 
          This significant rise reflects increased demand and market dynamics impacting precious metals in the domestic market.</p>
        <a href="content.php" class="btn">Read More</a>

      </section>

      
      <!-- Right Sidebar -->
      <aside class="sidebar">
        <h3 class="opinion-title">OPINION</h3>
        <?php
        $opinions = $conn->query("SELECT title, content FROM opinions ORDER BY id ASC");
        if ($opinions && $opinions->num_rows > 0) {
          while ($op = $opinions->fetch_assoc()) {
            echo '<div class="opinion">';
            echo '<h4>' . htmlspecialchars($op['title']) . '</h4>';
            echo '<p>' . htmlspecialchars($op['content']) . '</p>';
            echo '</div>';
          }
        } else {
          echo '<p>No opinions available.</p>';
        }
        ?>
      </aside>

    </main>
  </main>
  
</body>

</html>
<?php include 'includes/footer.php';