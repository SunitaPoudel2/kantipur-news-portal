<?php
include 'includes/header.php';
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Full News Articles | Kantipur Daily</title>
  <link rel="stylesheet" href="../assests/index.css" />
  <style>
    
* {
  box-sizing: border-box;
}

/* Body and Main container */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #eef1f5;
  color: #2c3e50;
  margin: 0;
  padding: 0;
  line-height: 1.6;
}

main {
  max-width: 900px;
  margin: 40px auto;
  background: #ffffff;
  padding: 30px 40px;
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  font-size: 1rem;
}

/* Page Title */
main > h3 {
  color: #004080;
  font-weight: 700;
  font-size: 2.6rem;
  text-align: center;
  margin-bottom: 2rem;
}

/* Each news section */
.blog-post {
  margin-bottom: 3rem;
  text-align: justify;
  color: #34495e;
  font-size: 1.1rem;
}

/* Article headline */
.blog-post > h3 {
  font-size: 1.8rem;
  font-weight: 700;
  color: #0c3a70;
  margin-bottom: 0.8rem;
}

/* Article images */
.blog-post img {
  display: block;
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 8px;
  margin: 1em 0 1.5em;
  background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

/* Paragraph styling */
.blog-post p {
  font-size: 1.05rem;
  line-height: 1.75;
  color: #4b5d6b;
  margin-bottom: 1.2em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  main {
    padding: 20px;
    margin: 20px auto;
  }

  main > h3 {
    font-size: 2rem;
  }

  .blog-post > h3 {
    font-size: 1.5rem;
  }

  .blog-post img {
    max-height: 250px;
  }
}

  </style>
</head>
<body>

  <main>
    <h3>Full News Articles</h3>

    <section class="blog-post">
      <h3>Judiciary reminds poll body to ensure voting rights for expats</h3>
      <img src="../uploads\thumbjudicary.jpg" alt="Voting Rights" />
      <p>
        Nepal’s judiciary has recently emphasized the need for the Election Commission to guarantee voting rights for Nepalis living abroad as the 2027 general elections approach. This comes amid growing concerns over whether Nepali expatriates will be able to cast their votes smoothly and securely. With millions of Nepalis living overseas, their participation is seen as crucial for strengthening democracy and representing the diaspora's interests. However, logistical challenges such as registration, ballot distribution, and verification processes remain hurdles to effective overseas voting. The judiciary's reminder signals the importance of establishing a robust and transparent voting system that upholds the rights of all Nepali citizens, regardless of their location.
      </p>
    </section>

    <section class="blog-post">
      <h3>Nepal, India home secretaries discuss border issues</h3>
      <img src="../uploads/download nepal india.jpg" alt="Border Talks" />
      <p>
        In a significant diplomatic engagement, the home secretaries of Nepal and India met to discuss ongoing border issues, focusing on security, cross-border crime prevention, and extradition protocols. The two nations share an extensive border, and maintaining peace and cooperation in these areas is critical for regional stability. The meeting covered strategies to enhance joint border patrols, improve intelligence sharing, and address issues affecting local border communities. Both sides expressed commitment to resolve disputes amicably and foster development projects that benefit populations on both sides of the border. This dialogue represents a continued effort to strengthen bilateral relations through mutual respect and collaboration.
      </p>
    </section>

    <section class="blog-post">
      <h3>Nepal’s foreign trade hits Rs2 trillion, driven by edible oil re-export boom</h3>
      <img src="../uploads/download.jpg" alt="Foreign Trade" />
      <p>
        Nepal’s foreign trade recently crossed the Rs 2 trillion mark, a milestone largely driven by the booming re-export of edible oils such as refined soybean and sunflower oils. This sector has grown significantly due to changes in India's import policies and the strategic use of Nepal as a processing and re-export hub. Traders import crude oils, refine them locally, and then export to India and other countries. While this has boosted Nepal’s export figures, it has also raised concerns regarding compliance with trade agreements like SAFTA, which require minimum local value addition. Additionally, despite this surge, Nepal faces a substantial trade deficit, highlighting the need for broader diversification of exports beyond edible oils to achieve sustainable economic growth.
      </p>
    </section>

    <section class="blog-post">
      <h3>Gold price jumps to Rs 197,600 per tola</h3>
      <img src="../uploads/GOLD.jpg" alt="Gold Price" />
      <p>
        The price of gold in Nepal witnessed a sharp increase, rising by Rs 2,100 per tola in a single day. According to the Federation of Nepal Gold and Silver Dealers’ Association, this surge is attributed to rising global gold prices, increased domestic demand, and fluctuations in the exchange rate. Gold remains a preferred investment and a traditional store of value in Nepal, especially in times of economic uncertainty. This rise impacts various sectors, from jewelry sales to the overall financial market sentiment. Consumers and investors are closely monitoring trends as gold prices continue to reflect global market dynamics and regional economic conditions.
      </p>
    </section>

    


  </main>

</body>
</html>
<?php include 'includes/footer.php';