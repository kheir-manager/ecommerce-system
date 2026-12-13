<?php
require_once 'config/database.php'; require_once 'includes/functions.php'; $page_title='Shop';
$category=(int)($_GET['category']??0); $q=trim($_GET['q']??'');
$sql="SELECT p.*,c.name category,s.store_name FROM products p JOIN categories c ON c.id=p.category_id JOIN stores s ON s.id=p.store_id WHERE p.status='active'";
$args=[]; if($category){$sql.=" AND p.category_id=?";$args[]=$category;} if($q!==''){$sql.=" AND (p.name LIKE ? OR p.description LIKE ?)";$args[]="%$q%";$args[]="%$q%";}
$sql.=" ORDER BY p.created_at DESC"; $st=$pdo->prepare($sql);$st->execute($args);$products=$st->fetchAll();
require 'includes/header.php'; ?>
<h1>Marketplace</h1><p class="muted">Find products from multiple trusted vendors.</p>
<form class="panel form-grid" method="get"><div><label>Search products</label><input name="q" value="<?= e($q) ?>" placeholder="Search electronics, fashion, groceries..."></div><div><label>Category</label><select name="category"><option value="0">All categories</option><?php foreach($pdo->query("SELECT * FROM categories ORDER BY name") as $c): ?><option value="<?= $c['id'] ?>" <?= $category==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div><div class="full"><button class="btn">Search</button></div></form>
<div class="grid"><?php foreach($products as $p): ?><article class="card"><div class="product-img"><?php if($p['image']): ?><img src="<?= e($p['image']) ?>" alt=""><?php else: ?>🛍️<?php endif; ?></div><div class="card-body"><h3><?= e($p['name']) ?></h3><div class="muted"><?= e($p['store_name']) ?> · <?= e($p['category']) ?></div><p class="price"><?= money($p['price']) ?></p><a class="btn btn-small" href="product.php?id=<?= (int)$p['id'] ?>">Details</a></div></article><?php endforeach; ?></div>
<?php if(!$products): ?><div class="panel empty">No products found. Try another search.</div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
