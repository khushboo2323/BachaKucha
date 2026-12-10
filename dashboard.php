<?php
require 'config.php'; require 'includes/functions.php'; require_login(); $pageTitle='Your dashboard'; $u=current_user();
if($u['role']==='admin'){header('Location: admin.php');exit;}
if($u['role']==='donor'){$s=$pdo->prepare("SELECT * FROM donations WHERE donor_id=? ORDER BY created_at DESC");$s->execute([$u['id']]);$rows=$s->fetchAll();}
else{$s=$pdo->prepare("SELECT r.status AS request_status,d.* FROM donation_requests r JOIN donations d ON d.id=r.donation_id WHERE r.requester_id=? ORDER BY r.created_at DESC");$s->execute([$u['id']]);$rows=$s->fetchAll();}
require 'includes/header.php'; ?>
<section class="page-hero wrap"><span class="eyebrow">Your space</span><h1>Hello, <em><?= e($u['name']) ?>.</em></h1><p><?= $u['role']==='donor'?'Manage the homemade food you have shared.':'Keep track of the food pickups you have requested.' ?></p></section>
<section class="section wrap"><div class="dashboard-top"><div><h2><?= $u['role']==='donor'?'Your food listings':'Your pickup requests' ?></h2><p class="muted">Account type: <?= e(ucfirst($u['role'])) ?></p></div><?php if($u['role']==='donor'): ?><a class="btn btn-primary" href="donate.php">+ Add food listing</a><?php else: ?><a class="btn btn-primary" href="find-food.php">Find food</a><?php endif; ?></div>
<div class="table-wrap"><table><thead><tr><th>Food</th><th>Quantity</th><th>Safe until</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['food_name']) ?></strong><small>Vegetarian · <?= e($r['area']) ?></small></td><td><?= (int)$r['quantity'] ?> portions</td><td><?= e(date('d M Y, g:i a',strtotime($r['safe_until']))) ?></td><td><span class="status"><?= e($r['request_status']??$r['status']) ?></span></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="4" class="empty-cell">Nothing here yet. Your activity will appear here.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require 'includes/footer.php'; ?>
