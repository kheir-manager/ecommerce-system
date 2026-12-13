<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$page_title='Home';
$cats=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$products=$pdo->query("SELECT p.*,c.name category,s.store_name FROM products p JOIN categories c ON c.id=p.category_id JOIN stores s ON s.id=p.store_id WHERE p.status='active' ORDER BY p.created_at DESC LIMIT 8")->fetchAll();
require 'includes/header.php';
?>
<section class="hero"><div><span class="hero-badge">ZANZIBAR · TANZANIA · BEYOND</span><h1>Discover more.<br>Shop smarter.</h1><p>Zanzi Prime Hub brings trusted sellers and diverse products together in one convenient online marketplace. Shop retail or explore wholesale opportunities.</p><a class="btn" href="shop.php">Explore marketplace</a> <a class="btn btn-light" href="register.php?role=vendor">Become a vendor</a></div><div class="hero-art">🛍️</div></section>
<div class="section-head"><h2>Shop by category</h2><a href="shop.php">View all products →</a></div>
<div class="grid"><?php foreach($cats as $c): ?><a class="card card-body" href="shop.php?category=<?= (int)$c['id'] ?>"><h3><?= e($c['name']) ?></h3><span class="muted">Explore products →</span></a><?php endforeach; ?></div>
<div class="section-head"><h2>Latest products</h2><a href="shop.php">Browse shop →</a></div>
<div class="grid"><?php foreach($products as $p): ?><article class="card"><div class="product-img"><?php if($p['image']): ?><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>"><?php else: ?>🛒<?php endif; ?></div><div class="card-body"><h3><?= e($p['name']) ?></h3><div class="muted"><?= e($p['store_name']) ?> · <?= e($p['category']) ?></div><p class="price"><?= money($p['price']) ?></p><a class="btn btn-small" href="product.php?id=<?= (int)$p['id'] ?>">View product</a></div></article><?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>
