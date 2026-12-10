<?php
require 'config.php'; require 'includes/functions.php'; require_role(['ngo','volunteer']);
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: find-food.php');exit;} verify_csrf();
$id=(int)($_POST['donation_id']??0);
$s=$pdo->prepare("SELECT id FROM donations WHERE id=? AND status='available' AND safe_until>NOW()");$s->execute([$id]);
if(!$s->fetch()){flash('This listing is no longer available.','error');header('Location: find-food.php');exit;}
try{$q=$pdo->prepare("INSERT INTO donation_requests(donation_id,requester_id) VALUES(?,?)");$q->execute([$id,current_user()['id']]);flash('Pickup request sent. The donor can review it in their dashboard.');}
catch(PDOException $e){flash('You have already requested this listing.','error');}
header('Location: dashboard.php');exit;
