<?php
require 'config.php'; require 'includes/functions.php'; require_role('donor');
$pageTitle='Share homemade food'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['food_name']??''); $qty=(int)($_POST['quantity']??0); $prepared=$_POST['prepared_at']??''; $safe=$_POST['safe_until']??''; $storage=trim($_POST['storage']??''); $area=trim($_POST['area']??''); $address=trim($_POST['address']??''); $desc=trim($_POST['description']??'');
 $p=strtotime($prepared); $x=strtotime($safe);
 if($name==='' || $qty<1 || !$p || !$x || $x<=$p || $x<=time() || $storage==='' || $area==='' || $address==='') $error='Please check the details. The safe-consumption deadline must be in the future and after preparation time.';
 else {
  $imagePath=null;
  if(!empty($_FILES['food_image']['name'])) {
   $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $mime=mime_content_type($_FILES['food_image']['tmp_name']);
   if(!isset($allowed[$mime]) || $_FILES['food_image']['size']>3*1024*1024) $error='Image must be JPG, PNG or WEBP and under 3 MB.';
   else { if(!is_dir('uploads')) mkdir('uploads',0755,true); $file=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; if(move_uploaded_file($_FILES['food_image']['tmp_name'],'uploads/'.$file)) $imagePath='uploads/'.$file; }
  }
  if(!$error) { $s=$pdo->prepare("INSERT INTO donations(donor_id,food_name,food_type,quantity,prepared_at,safe_until,storage,area,address,description,image_path) VALUES(?,?,'vegetarian',?,?,?,?,?,?,?,?)"); $s->execute([current_user()['id'],$name,$qty,date('Y-m-d H:i:s',$p),date('Y-m-d H:i:s',$x),$storage,$area,$address,$desc,$imagePath]); flash('Your vegetarian food listing is now live. Thank you for sharing!'); header('Location: dashboard.php'); exit; }
 }
}
require 'includes/header.php'; ?>
<section class="page-hero wrap"><span class="eyebrow">Household food donation</span><h1>Share a little <em>goodness.</em></h1><p>List safe, surplus homemade vegetarian food for verified community partners nearby.</p></section>
<section class="form-page wrap"><div class="form-card"><div class="notice">🥬 <strong>Vegetarian food only.</strong> This platform does not accept meat, fish, eggs or food containing them. Only list food that has been handled and stored safely.</div><?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data" class="form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="form-two"><label>Food name<input name="food_name" required placeholder="e.g. Homemade dal and rice"></label><label>Quantity (portions)<input type="number" name="quantity" min="1" required placeholder="e.g. 5"></label></div><div class="form-two"><label>Prepared date & time<input type="datetime-local" name="prepared_at" required></label><label>Safe-consumption deadline<input type="datetime-local" name="safe_until" required></label></div><div class="form-two"><label>Storage conditions<select name="storage" required><option value="">Choose storage</option><option>Refrigerated</option><option>Kept hot</option><option>Room temperature</option></select></label><label>Area / locality<input name="area" required placeholder="e.g. Navrangpura"></label></div><label>Pickup address<textarea name="address" required rows="2" placeholder="Enter a pickup address. Share only what is needed for collection."></textarea></label><label>Food photo (optional)<input type="file" name="food_image" accept="image/jpeg,image/png,image/webp"></label><label>Additional details (optional)<textarea name="description" rows="3" placeholder="Ingredients, allergens, packing details..."></textarea></label><button class="btn btn-primary">Publish food listing →</button></form></div><aside class="safety-card"><span class="safety-icon">✳</span><h3>Safety comes first.</h3><p>Food should be fresh, properly prepared, packed and stored. Never donate food that smells unusual, looks spoiled or has been left out unsafely.</p><p class="muted small">The deadline entered is provided by the donor and is not an independent food-safety certification.</p></aside></section>
<?php require 'includes/footer.php'; ?>
