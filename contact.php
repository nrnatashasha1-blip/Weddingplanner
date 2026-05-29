<?php
session_start();

// Sambung ke database
$conn = new mysqli("localhost", "root", "", "boutiquewedding");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Prepared statement untuk selamat dari SQL injection
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $success = "Thank you! Your message has been sent.";
    } else {
        $success = "Oops! Something went wrong. Please try again.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Boutique Wedding</title>

<style>
body{font-family:Arial, sans-serif;margin:0;background:#fafafa;}
header{background:#d63384;color:white;padding:18px 40px;display:flex;justify-content:space-between;align-items:center;}
nav a{color:white;margin-left:20px;text-decoration:none;font-weight:bold;}
nav a:hover{text-decoration:underline;}
.hero{background:linear-gradient(rgba(214,51,132,0.8),rgba(214,51,132,0.8)), url("images/f62daa8bf28aa67c0d96e23e9dfe8d91.jpg");background-size:cover;background-position:center;height:260px;display:flex;align-items:center;justify-content:center;color:white;text-align:center;}
.hero h1{font-size:42px;margin:0;}
.hero p{font-size:18px;}
.contact-container{max-width:1100px;margin:60px auto;display:grid;grid-template-columns:1fr 1fr;gap:40px;padding:0 20px;}
.contact-info{background:white;padding:35px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.1);}
.contact-info h2{color:#d63384;margin-top:0;}
.contact-info p{line-height:1.7;color:#555;margin-bottom:18px;}
.info-box{margin-bottom:20px;}
.contact-form{background:white;padding:35px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.1);}
.contact-form h2{color:#d63384;margin-top:0;}
form input, form textarea{width:100%;padding:12px;margin-top:8px;margin-bottom:18px;border:1px solid #ddd;border-radius:8px;font-size:14px;}
form textarea{height:120px;}
button{background:#d63384;color:white;border:none;padding:12px 25px;border-radius:25px;font-size:15px;cursor:pointer;}
button:hover{background:#a02863;}
.success{background:#e8ffe8;padding:10px;border-radius:6px;margin-bottom:15px;color:green;}
.whatsapp{display:inline-block;margin-top:15px;background:#25D366;color:white;padding:10px 18px;border-radius:20px;text-decoration:none;font-weight:bold;}
.whatsapp:hover{background:#1ebe5b;}
footer{text-align:center;padding:25px;background:#eee;margin-top:60px;}
</style>
</head>

<body>

<header>
<h1>Boutique Wedding</h1>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="gallery.php">Gallery</a>
<a href="collection.php">Collection</a>
<a href="wishlist.php">Wishlist</a>
<a href="contact.php">Contact</a>
</nav>
</header>

<section class="hero">
<div>
<h1>Contact Us</h1>
<p>We are ready to help make your wedding beautiful</p>
</div>
</section>

<section class="contact-container">

<div class="contact-info">
<h2>Our Boutique</h2>
<p>
Boutique Wedding provides elegant bridal collections including Baju Kurung,
Kebaya, Songket, and modern Muslim bridal fashion. Our mission is to help
every bride feel confident, beautiful, and special on her big day.
</p>
<div class="info-box">
<b>📍 Address</b><br>Boutique Wedding Studio<br>Kuala Lumpur, Malaysia
</div>
<div class="info-box">
<b>📞 Phone</b><br>+60 10-3601763
</div>
<div class="info-box">
<b>📧 Email</b><br>boutiquewedding@email.com
</div>
<a class="whatsapp" href="https://wa.me/60103601763">Chat via WhatsApp</a>
</div>

<div class="contact-form">
<h2>Send Message</h2>
<?php if($success!=""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>
<form method="post">
<label>Your Name</label>
<input type="text" name="name" required>
<label>Your Email</label>
<input type="email" name="email" required>
<label>Your Message</label>
<textarea name="message" required></textarea>
<button type="submit">Send Message</button>
</form>
</div>

</section>

<footer>
© 2026 Boutique Wedding. All rights reserved.
</footer>

</body>
</html>