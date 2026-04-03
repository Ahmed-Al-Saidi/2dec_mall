<?php
session_start();
require "../config/db.php";

if(!isset($_SESSION['user_id'])){
 header("location: ../auth/login.php");
 exit;
}
if(!isset($_SESSION['invoice_id'])){
    $pdo->prepare("INSERT INTO invoices (shop_id) VALUES (?)")->execute([$_SESSION['shop_id']]);
    $_SESSION['invoice_id'] = $pdo->lastInsertId();
}
if(isset($_GET['add'])){
    $stmt = $pdo->prepare("INSERT INTO invoice_products (invoice_id, product_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['invoice_id'], $_GET['add']]);
}       
if(isset($_GET['remove'])){
    $stmt = $pdo->prepare("DELETE FROM invoice_products WHERE invoice_id=? AND product_id=? LIMIT 1");
    $stmt->execute([$_SESSION['invoice_id'], $_GET['remove']]);
}
$products=$pdo->prepare("SELECT * FROM products");
$products->execute();
$products=$products->fetchAll();

?>

<link rel="stylesheet" href="../css/style.css">

<header>قطع غيار السيارات
  <br>
  <p>مرحبًا <?= $_SESSION['user_name'] ?></p>
</header>


<div class="container">
 <div class="cards">
  <?php foreach($products as $p):?>
   <div class="card">
    <img src="../images/<?= $p['image'] ?>">
    <h3><?= $p['name'] ?></h3>
    <p><?= $p['price'] ?> ريال</p>
    <a href="?add=<?= $p['id'] ?>">إضافة للسلة</a>
   </div>
  <?php endforeach; ?>
 </div>
 <br>
 <br>
 <a href="invoice.php">عرض الفاتورة</a>
 <br>
 <a href="../auth/logout.php">تسجيل خروج</a>
</div>
