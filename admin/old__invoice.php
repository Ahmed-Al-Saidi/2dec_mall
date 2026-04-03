<?php
require "../config/db.php";

// Fetch all invoices
$stmt = $pdo->prepare("SELECT i.id, i.shop_id, i.created_at FROM invoices i ORDER BY i.id DESC");
$stmt->execute();
$invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<link rel="stylesheet" href="../css/style.css">
<header>الفواتير القديمة</header>
<div class="container">
<table border="1">
	<tr>
		<th>رقم الفاتورة</th>
		<th>المتجر</th>
		<th>تاريخ الإنشاء</th>
		<th>المنتجات</th>
		<th>الإجمالي</th>
	</tr>
	<?php foreach($invoices as $inv): ?>
		<?php
			// Fetch products for this invoice
			$stmt2 = $pdo->prepare("SELECT p.name, p.price, p.image FROM invoice_products ip JOIN products p ON ip.product_id = p.id WHERE ip.invoice_id = ?");
			$stmt2->execute([$inv['id']]);
			$products = $stmt2->fetchAll(PDO::FETCH_ASSOC);
			$total = 0;
		?>
		<tr>
			<td><?= $inv['id'] ?></td>
			<td><?= $inv['shop_id'] ?></td>
			<td><?= $inv['created_at'] ?></td>
			<td>
				<?php foreach($products as $p): ?>
					<?= $p['name'] ?> (<?= $p['price'] ?> ريال)<br>
					<img src="../images/<?= $p['image'] ?>" alt="<?= $p['name'] ?>" width="40"><br>
					<?php $total += $p['price']; ?>
				<?php endforeach; ?>
			</td>
			<td><?= $total ?> ريال</td>
		</tr>
	<?php endforeach; ?>
</table>
</div>