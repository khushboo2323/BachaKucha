<?php
// Run once in your browser, then DELETE this file.
// Example: http://localhost/bacha_kucha/setup_admin.php
require 'config.php';
$email='admin@bachakucha.local'; $password='Admin@123';
$s=$pdo->prepare("SELECT id FROM users WHERE email=?");$s->execute([$email]);
if(!$s->fetch()){$q=$pdo->prepare("INSERT INTO users(name,email,password,role,is_verified,is_active) VALUES(?,?,?,?,1,1)");$q->execute(['Bacha Kucha Admin',$email,password_hash($password,PASSWORD_DEFAULT),'admin']);}
echo "Admin account ready.<br>Email: admin@bachakucha.local<br>Password: Admin@123<br><strong>Delete setup_admin.php now and change this password after first login.</strong>";
