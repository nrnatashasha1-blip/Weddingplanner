<?php
session_start();
include('config/db.php');

// Koleksi statik
$collections = [
  1 => ["image"=>"images/f62daa8bf28aa67c0d96e23e9dfe8d91.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
2 => ["image"=>"images/1a79c154e426d494b43349d83ab6163b.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch for brides-to-be."],
3 => ["image"=>"images/e6b79c93b23e18751681f8d93fd28f88.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
4 => ["image"=>"images/24d18e47ed2573910e980b6402eb6c6a.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
5 => ["image"=>"images/910d0a3ca83f0dc574f7596dce868e0c.jpg","title"=>"Baju Kurung Special","desc"=>"A special design with modern twist."],
6 => ["image"=>"images/259ea2f44453457f060f9f361502fe5d.jpg","title"=>"Bridal Jewelry","desc"=>"Elegant jewelry set to complete your bridal look."],
7 => ["image"=>"images/f94b495e18d952bc12080464cc107f31.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
8 => ["image"=>"images/7d7740f966308353e9e01126a978c834.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch."],
9 => ["image"=>"images/edf079d898c6e131225cf55b15fc4c67.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
10 => ["image"=>"images/9decd20008953483da36d953b8664b66.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
11 => ["image"=>"images/be848c7ae285ff3e39495503d561bb99.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
12 => ["image"=>"images/9425e3d07d020d2363894f54d60dad0b.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch."],
13 => ["image"=>"images/e2a50d9eae75dc06fa0c78465a5c6734.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
14 => ["image"=>"images/4dd9c7bce62e3278c01f9aa1e726233b.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
17 => ["image"=>"images/62c93c3071e9fab0ff359614dde9b31d.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
18 => ["image"=>"images/a0d398b04431bbb7c8dadfa067f4a87d.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch."],
19 => ["image"=>"images/e6b79c93b23e18751681f8d93fd28f88.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
20=> ["image"=>"images/988e290d489874ca6d5fd7e983f6b7e5.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
21 => ["image"=>"images/669dcbfb950c55f717d286ea7653ce75.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
22 => ["image"=>"images/eb31e59bf4ebda0dca81355912b5db2e.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch."],
23 => ["image"=>"images/38258a49a7ccb312b2f393ca51050422.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
24 => ["image"=>"images/3e504f57267f3a65648fea6bc22fd4ac.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
26 => ["image"=>"images/ed8adbec58893b2f2a587b9aa561b71f.jpg","title"=>"Elegant Baju Kurung","desc"=>"Classic Malay bridal attire with modern elegance."],
27 => ["image"=>"images/410aabd2230ec4849710759fca757f02.jpg","title"=>"Modern Kebaya","desc"=>"Stylish Kebaya with Islamic touch."],
28 => ["image"=>"images/7b082bd254b89c8e487c55c046026bf1.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
29 => ["image"=>"images/a04ffbb7fe86b2294e2cd28156f252a4.jpg","title"=>"Bridal Accessories","desc"=>"Complete your look with elegant accessories."],
30 => ["image"=>"images/24cc82f3ea3f0a8227ef8308f07307f2.jpg","title"=>"Songket Collection","desc"=>"Premium traditional Songket fabrics and designs."],
];


// Ambil produk database
$db_products = [];
$result = $conn->query("SELECT * FROM products");
if($result && $result->num_rows>0){
    while($row = $result->fetch_assoc()){
        $db_products[$row['id']] = $row;
    }
}

// Handle add to wishlist
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['wishlist_id'], $_POST['wishlist_type'])){
    $id = $_POST['wishlist_id'];
    $type = $_POST['wishlist_type']; // 'static' atau 'db'

    if(!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

    // Cipta key sama seperti wishlist.php
    if($type == 'static') $key = 's'.$id;
    elseif($type == 'db') $key = 'p'.$id;
    else $key = $id; // fallback

    // Cek duplicate
    if(!in_array($key, $_SESSION['wishlist'])) $_SESSION['wishlist'][] = $key;

    $message = "Item added to wishlist!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Collection</title>
<style>
body{font-family:Arial;margin:0;background:#fdf6f9;}
header{background:#d63384;color:white;padding:15px 30px;display:flex;justify-content:space-between;}
header a{color:white;margin-left:15px;text-decoration:none;}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;padding:30px;}
.card{background:white;border-radius:12px;box-shadow:0 6px 15px rgba(0,0,0,0.1);overflow:hidden;text-align:center;padding-bottom:15px;}
.card img{width:100%;height:200px;object-fit:cover;}
.card h3{color:#d63384;margin:10px 0;}
.card p{color:#555;font-size:14px;padding:0 10px;}
.card a, .card button{display:inline-block;margin:5px;padding:8px 15px;background:#d63384;color:white;border-radius:20px;text-decoration:none;border:none;cursor:pointer;}
.card a:hover, .card button:hover{background:#a8325c;}
.message{color:green;text-align:center;margin-top:10px;}
</style>
</head>
<body>
<header>
<h2>Boutique Wedding</h2>
<div>
<a href="index.php">Home</a>
<a href="collection.php">Collection</a>
<a href="wishlist.php">Wishlist (<?= isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0 ?>)</a>
</div>
</header>

<?php if(isset($message)) echo "<p class='message'>$message</p>"; ?>

<div class="grid">
<!-- Static Collection -->
<?php foreach($collections as $id => $c){ ?>
<div class="card">
    <img src="<?= $c['image'] ?>" alt="<?= $c['title'] ?>">
    <h3><?= $c['title'] ?></h3>
    <p><?= $c['desc'] ?></p>
    <a href="collection_detail.php?id=<?= $id ?>">View Details</a>
    <form method="POST">
        <input type="hidden" name="wishlist_id" value="<?= $id ?>">
        <input type="hidden" name="wishlist_type" value="static">
        <button type="submit">Add to Wishlist</button>
    </form>
</div>
<?php } ?>

<!-- DB Products -->
<?php foreach($db_products as $row){ ?>
<div class="card">
    <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
    <h3><?= htmlspecialchars($row['name']) ?></h3>
    <p><?= htmlspecialchars($row['category']) ?></p>
    <a href="collection_detail.php?id=<?= $row['id'] ?>">View Details</a>
    <form method="POST">
        <input type="hidden" name="wishlist_id" value="<?= $row['id'] ?>">
        <input type="hidden" name="wishlist_type" value="db">
        <button type="submit">Add to Wishlist</button>
    </form>
</div>
<?php } ?>
</div>
</body>
</html>