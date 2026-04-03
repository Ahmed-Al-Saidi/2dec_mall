<?php
session_start();
require "../config/db.php";
$items = [];
if(isset($_SESSION['invoice_id'])){
  // Handle item deletion
  if (isset($_GET['remove'])) {
    $stmt = $pdo->prepare("DELETE FROM invoice_products WHERE invoice_id = ? AND product_id = ? LIMIT 1");
    $stmt->execute([$_SESSION['invoice_id'], $_GET['remove']]);
  }
  // Fetch items
  $stmt = $pdo->prepare("SELECT p.id, p.name, p.price, p.image
    FROM invoice_products ip 
    JOIN products p ON ip.product_id = p.id
    WHERE ip.invoice_id = ?");
  $stmt->execute([$_SESSION['invoice_id']]);
  $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
$total = 0;
?>

<link rel="stylesheet" href="../css/style.css">
<header>الفاتورة</header>
<table border="1">
    <th>اسم المنتج</th> 
    <th>السعر</th>
    <th>الصوره</th>
    <th>حذف</th>

<div class="container">
<?php foreach($items as $i): 
   $total += $i['price'];
 ?>
  <tr>
    <td><?= $i['name']; ?></td>
    <td><?= $i['price'] ?> ريال</td>
    <td><img src="../images/<?= $i['image'] ?>" alt="<?= $i['name'] ?>" width="50"></td>
    <td>
      <a href="?remove=<?= $i['id'] ?>" onclick="return confirm('هل أنت متأكد من ازله هذا المنتج؟');" style="color:red; font-weight:bold;">ازاله من السله</a>
    </td>
  </tr>
<?php endforeach; ?>
  </table>    
<br>
 <div class="total">
  الإجمالي: <?= $total ?> ريال
 </div>
 <br>
 <br>
 <a href="story.php">رجوع للمتجر</a>
</div>