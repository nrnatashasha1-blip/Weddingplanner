<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Boutique Wedding</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* ===== Hero Video ===== */
.hero-banner {
    position: relative;
    width: 100%;
    height: 500px;
    overflow: hidden;
}

.video-wrapper iframe {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-banner .slide-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: #fff;
    background-color: rgba(0,0,0,0.3);
    padding: 20px 40px;
    border-radius: 10px;
}

.slide-text h2 {
    font-size: 48px;
    margin-bottom: 10px;
}

.slide-text p {
    font-size: 24px;
    margin-bottom: 20px;
}

.cta-button {
    display: inline-block;
    padding: 12px 30px;
    background-color: #d63384;
    color: #fff;
    border-radius: 25px;
    font-size: 18px;
    text-decoration: none;
    transition: background-color 0.3s;
}

.cta-button:hover {
    background-color: #a02863;
}

.banner-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 gambar side by side */
    gap: 10px;
    width: 100%;
    margin: 20px auto;
}

.banner-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.banner-item img {
    width: 100%;
    height: 300px; /* boleh adjust tinggi ikut design */
    object-fit: cover; /* pastikan gambar penuh tanpa distorsi */
    display: block;
}

.caption {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0,0,0,0.5);
    color: #fff;
    padding: 5px 12px;
    border-radius: 5px;
    font-size: 14px;
}


/* ===== Welcome Section ===== */
.welcome {
    text-align: center;
    padding: 60px 20px;
}

.welcome h2 {
    font-size: 36px;
    margin-bottom: 10px;
    color: #d63384;
}

.welcome p {
    font-size: 18px;
    margin-bottom: 40px;
    color: #555;
}

/* Category Cards */
.welcome-categories {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    margin-bottom: 40px;
}

.category-card {
    width: 220px;
    text-align: center;
    transition: transform 0.3s;
}

.category-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-card h3 {
    margin-top: 12px;
    font-size: 18px;
    color: #d63384;
}

/* ===== Featured Collections ===== */
.featured-collections {
    text-align: center;
    padding: 60px 20px;
}

.collection-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}

.collection-card {
    width: 250px;
    text-align: center;
}

.collection-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 12px;
    transition: transform 0.3s;
}

.collection-card:hover img {
    transform: scale(1.05);
}

.collection-card h3 {
    margin-top: 12px;
    color: #d63384;
}

/* ===== About Section ===== */
.about {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 40px;
    padding: 60px 20px;
    background-color: #fff0f5;
    flex-wrap: wrap;
}

.about img {
    width: 400px;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.about-text {
    max-width: 500px;
}

.about-text h2 {
    font-size: 32px;
    color: #d63384;
    margin-bottom: 15px;
}

.about-text p {
    font-size: 18px;
    color: #555;
}

/* ===== Contact Section ===== */
.contact-form {
    text-align: center;
    padding: 60px 20px;
    background-color: #fff;
}

.contact-form input,
.contact-form textarea {
    width: 80%;
    max-width: 500px;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.contact-form button {
    padding: 12px 30px;
    background-color: #d63384;
    color: #fff;
    border: none;
    border-radius: 25px;
    font-size: 18px;
    cursor: pointer;
}

.contact-form button:hover {
    background-color: #a02863;
}

/* ===== Footer ===== */
footer {
    background-color: #d63384;
    color: #fff;
    text-align: center;
    padding: 20px;
}

/* ===== Responsive ===== */
@media(max-width: 768px){
    .banner-grid, .welcome-categories, .collection-cards {
        flex-direction: column;
        align-items: center;
    }
    .category-card, .banner-item, .collection-card {
        width: 80%;
        height: auto;
    }
    .about {
        flex-direction: column;
    }
    .about img {
        width: 90%;
        max-width: 400px;
    }
}
</style>
</head>
<body>

<<header>
    <h1>Boutique Wedding</h1>
    <nav>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#gallery">Gallery</a>
    <a href="collection.php">Collection</a>
    <a href="wishlist.php">Wishlist</a>
    <a href="contact.php">Contact</a>
    <?php if(isset($_SESSION['id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>

</header>

<!-- Banner Grid -->
<section class="banner-grid">
    <div class="banner-item">
        <img src="images/6520e44b1007637c8e99f275d06b4111.jpg" alt="Elegant Dresses">
        <div class="caption">Elegant Dresses</div>
    </div>
    <div class="banner-item">
        <img src="images/4dd9c7bce62e3278c01f9aa1e726233b.jpg" alt="Accessories">
        <div class="caption">Accessories</div>
    </div>
    <div class="banner-item">
        <img src="images/04ec41fa0777d0c2b23ac4b5dbeff05c.jpg" alt="Dream Venues">
        <div class="caption">Dream Venues</div>
    </div>
    <div class="banner-item">
        <img src="images/4822a13a4501344765e2f812fb8761cc.jpg" alt="Memorable Moments">
        <div class="caption">Memorable Moments</div>
    </div>
</section>

<!-- Hero Section -->
<section class="hero-banner">
  <!-- Video -->
  <div class="video-wrapper">
    <iframe 
      src="https://www.youtube.com/embed/E-97_ytpFCY?autoplay=1&mute=1&loop=1&playlist=E-97_ytpFCY" 
      title="Dream Wedding Video" 
      frameborder="0" 
      allow="autoplay; fullscreen" 
      allowfullscreen>
    </iframe>
  </div>

  <!-- Text bawah video -->
  <div class="hero-text">
    <h2>Your Dream Wedding</h2>
    <p>Make it unforgettable</p>
    <p>with our Malay & Islamic bridal collections</p>
    <a href="collection.php" class="cta-button">View Collection</a>
  </div>
</section>

<section id="about">
  <h2>About Us</h2>
  <p>
    At Boutique Wedding, we believe every love story deserves to be celebrated with elegance and authenticity. 
    Our collections are thoughtfully designed to blend Malay and Islamic traditions with modern sophistication, 
    creating timeless pieces for your special day. From graceful bridal attire to curated accessories, 
    we are dedicated to making your wedding not only beautiful, but truly unforgettable.
  </p>

  <div class="about-images">
    <img src="images/fb9f81e98299c146b76109083a983b32.jpg" alt="Bridal Showcase">
    <img src="images/2c1fd2df27f35b32d0572cd1b394c7fb.jpg" alt="Traditional Wedding">
  </div>
</section>

<!-- Welcome Section -->
<section class="welcome">
    <h2>Welcome to Dream Wedding Boutique</h2>
    <p>Your dream wedding, our passion. Explore our Malay & Islamic bridal collections.</p>
    <div class="welcome-categories">
        <div class="category-card">
            <img src="images/47f7afa33b59ec0188b2de4eaf3e53b6.jpg" alt="Bridal Attire">
            <h3>Bridal Attire</h3>
        </div>
        <div class="category-card">
            <img src="images/f38356fd714192e6362fd4890dc4a722.jpg" alt="Accessories">
            <h3>Accessories</h3>
        </div>
        <div class="category-card">
            <img src="images/d99da18c6b4bca4ec7094d5d214e1d11.jpg" alt="Inspiration Gallery">
            <h3>Inspiration Gallery</h3>
        </div>
        <div class="category-card">
            <img src="images/b9341c1d15d911ec030c9a2621f3442a.jpg" alt="Consultation">
            <h3>Consultation</h3>
        </div>
    </div>
</section>

<!-- Featured Collections -->
<section class="featured-collections">
    <h2>Featured Collections</h2>
    <div class="collection-cards">
        <div class="collection-card">
            <img src="images/a9110526b849a9022be2abd212af4403.jpg" alt="Collection 1">
            <h3>Elegant Baju Kurung</h3>
        </div>
        <div class="collection-card">
            <img src="images/a596cb950fa2a90beaca1495e0cc97ae.jpg" alt="Collection 2">
            <h3>Modern Kebaya</h3>
        </div>
        <div class="collection-card">
            <img src="images/e2a50d9eae75dc06fa0c78465a5c6734.jpg" alt="Collection 3">
            <h3>Songket Collection</h3>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery">
  <h2>Our Gallery</h2>
  <div class="gallery">
      <img src="images/2a72046cec6c469b22445df1245ca539.jpg" alt="Wedding 1">
      <img src="images/997bafd8fb5494bf59dffccb79594a94.jpg" alt="Wedding 2">
      <img src="images/e63823bd88f19efef60d43d6422c28d6.jpg" alt="Wedding 3">
      <img src="images/9776df45d1f7b06d33236f5d469c22f9.jpg" alt="Wedding 4">
          <!-- Baris kedua -->
    <img src="images/f63eb4e8eda451232788480172df27dc.jpg" alt="Wedding 5">
    <img src="images/e3f347390fb75d2b5478454248345fc2.jpg" alt="Wedding 6">
    <img src="images/b779039d39ff16131b44b7c0c3425e70.jpg" alt="Wedding 7">
    <img src="images/4bd455ffdc1c55bc0f63f584ce1eec57.jpg" alt="Wedding 8">
  </div>
</section>
>

<!-- Footer -->
<footer>
    <p>&copy; <?= date('Y'); ?> Boutique Wedding</p>
</footer>
</body>
</html>