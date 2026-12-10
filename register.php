<?php
require 'config.php'; require 'includes/functions.php';
$pageTitle='Create an account'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??'');
 $role=$_POST['role']??''; $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || !in_array($role,['donor','ngo','volunteer'],true)) $error='Please complete all fields. Password must be at least 8 characters.';
 else {
  try { $s=$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)"); $s->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$role]); flash('Account created. You can now log in.'); header('Location: login.php'); exit; }
  catch(PDOException $e){$error='This email may already be registered. Please try logging in.';}
 }
}
require 'includes/header.php'; ?>
<section class="auth-wrap"><div class="auth-aside"><span class="eyebrow">Be part of the change</span><h1>Make sharing<br><em>second nature.</em></h1><p>Join a local network that helps surplus homemade vegetarian food reach people nearby.</p><div class="aside-quote">“A meal shared is a little hope passed on.”</div></div><div class="auth-card"><span class="eyebrow">Create your account</span><h2>Welcome to Bacha Kucha</h2><p class="muted">Choose how you'd like to take part.</p><?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Full name<input name="name" required maxlength="100" placeholder="Your name"></label><label>Email address<input type="email" name="email" required placeholder="you@example.com"></label><label>Phone number<input name="phone" required maxlength="20" placeholder="Contact number"></label><label>I want to join as<select name="role" required><option value="donor">Household food donor</option><option value="ngo">NGO / community organisation</option><option value="volunteer">Volunteer</option></select></label><label>Password<input type="password" name="password" required minlength="8" placeholder="At least 8 characters"></label><button class="btn btn-primary btn-full">Create account</button></form><p class="auth-bottom">Already registered? <a href="login.php">Log in</a></p></div></section>
<?php require 'includes/footer.php'; ?>
