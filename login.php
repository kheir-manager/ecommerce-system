<?php
require_once 'config/database.php';require_once 'includes/functions.php';if(current_user())redirect(dashboard_url());
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';$st=$pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");$st->execute([$email]);$u=$st->fetch();if($u&&password_verify($pass,$u['password'])){session_regenerate_id(true);unset($u['password']);$_SESSION['user']=$u;redirect(dashboard_url());}else{flash('Invalid email or password, or account is inactive.','error');}}
$page_title='Login';require 'includes/header.php'; ?>
<div class="form-card"><h1>Welcome back</h1><p class="muted">Login to your Zanzi Prime Hub account.</p><?php show_flash(); ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email address</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><br><br><button class="btn">Login</button></form><p>New here? <a href="register.php">Create an account</a></p></div>
<?php require 'includes/footer.php'; ?>
