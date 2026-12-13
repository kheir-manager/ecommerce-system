<?php
require_once 'config/database.php';require_once 'includes/functions.php';if(current_user())redirect(dashboard_url());
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$role=$_POST['role']??'customer';$password=$_POST['password']??'';$store=trim($_POST['store_name']??'');
if(!in_array($role,['customer','vendor','business'],true))$role='customer';
if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8){flash('Enter a valid name/email and a password of at least 8 characters.','error');}
else{$st=$pdo->prepare("SELECT id FROM users WHERE email=?");$st->execute([$email]);if($st->fetch()){flash('This email is already registered.','error');}else{
$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)")->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$role]);$uid=(int)$pdo->lastInsertId();
if($role==='vendor'){$pdo->prepare("INSERT INTO vendors(user_id,business_name,status) VALUES(?,?,'pending')")->execute([$uid,$store?:$name]);}
if($role==='business'){$pdo->prepare("INSERT INTO business_profiles(user_id,company_name) VALUES(?,?)")->execute([$uid,$store?:$name]);}
flash($role==='vendor'?'Account created. Your vendor application is awaiting admin approval.':'Account created. You can now log in.');redirect('login.php');}}}
$page_title='Register';require 'includes/header.php'; ?>
<div class="form-card"><h1>Create account</h1><p class="muted">Join Zanzi Prime Hub as a customer, business buyer or vendor.</p><?php show_flash(); ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Full name</label><input name="name" required><label>Email address</label><input type="email" name="email" required><label>Phone number</label><input name="phone"><label>Account type</label><select name="role" id="role"><option value="customer">Customer</option><option value="business">Business buyer (B2B)</option><option value="vendor" <?= ($_GET['role']??'')==='vendor'?'selected':'' ?>>Vendor / Seller</option></select><div id="store-field"><label>Business / Store name</label><input name="store_name" placeholder="Your business or store name"></div><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required><br><br><button class="btn">Create account</button></form><p>Already registered? <a href="login.php">Login</a></p></div>
<script>const r=document.getElementById('role'),sf=document.getElementById('store-field');function toggleStore(){sf.style.display=r.value==='customer'?'none':'block'}r.addEventListener('change',toggleStore);toggleStore();</script>
<?php require 'includes/footer.php'; ?>
