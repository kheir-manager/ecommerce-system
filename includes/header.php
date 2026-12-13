<?php require_once __DIR__.'/functions.php'; ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Zanzi Prime Hub') ?> | Zanzi Prime Hub</title>
<link rel="stylesheet" href="/zanzi-prime-hub/assets/css/style.css">
</head><body>
<header class="topbar"><div class="container nav">
<a class="brand" href="index.php"><span class="brand-mark">ZP</span><span>Zanzi <b>Prime Hub</b><small>Marketplace</small></span></a>
<button class="menu-toggle" onclick="document.querySelector('.navlinks').classList.toggle('open')">☰</button>
<nav class="navlinks">
<a href="/zanzi-prime-hub/index.php">Home</a><a href="/zanzi-prime-hub/shop.php">Shop</a><a href="/zanzi-prime-hub/b2b.php">Wholesale / B2B</a>
<?php if (current_user()): ?>
<a href="<?= e(dashboard_url()) ?>">Dashboard</a><a href="/zanzi-prime-hub/cart.php">Cart</a><?php if(in_array(current_user()['role'],['customer','business'],true)): ?><a href="/zanzi-prime-hub/customer/returns.php">Returns</a><?php endif; ?><a href="/zanzi-prime-hub/logout.php">Logout</a>
<?php else: ?><a href="/zanzi-prime-hub/login.php">Login</a><a class="btn btn-small" href="/zanzi-prime-hub/register.php">Join / Register</a><?php endif; ?>
</nav></div></header>
<main class="container main-content"><?php show_flash(); ?>
