<?php
include 'config/db.php';
session_start();

if(!isset($_GET['id'])) {
    header("Location: collection.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']); ?></title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'index.php'; ?>
<main>
<h2><?= htmlspecialchars($product['name']); ?></h2>
<img src="images/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
<p>Category: <?= htmlspecialchars($product['category']); ?></p>
<p>Price: RM<?= htmlspecialchars($product['price']); ?></p>
</main>
</body>
</html>