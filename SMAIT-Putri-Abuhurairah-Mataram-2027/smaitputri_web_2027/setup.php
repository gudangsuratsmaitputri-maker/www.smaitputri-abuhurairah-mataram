<?php
session_start();require __DIR__.'/koneksi.php';require __DIR__.'/functions.php';
if((int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0){http_response_code(403);exit('Admin sudah dibuat. Hapus setup.php dari hosting.');}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$name=trim($_POST['name']??'');$u=trim($_POST['username']??'');$pw=$_POST['password']??'';$cf=$_POST['confirm']??'';
if(!$name||!preg_match('/^[A-Za-z0-9._@-]{3,100}$/',$u)||strlen($pw)<12||$pw!==$cf)$err='Periksa nama, username, dan password (minimal 12 karakter serta harus sama).';
else{$st=$pdo->prepare("INSERT INTO users(username,password_hash,full_name,role,is_active) VALUES(?,?,?,'admin',1)");$st->execute([$u,password_hash($pw,PASSWORD_DEFAULT),$name]);header('Location: admin/login.php');exit;}}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><link rel="stylesheet" href="assets/style.css"><body class="login"><form method="post" class="form"><h1>Buat admin pertama</h1><?php if($err)echo '<p class="notice">'.e($err).'</p>';?><input type="hidden" name="csrf" value="<?=e(csrf())?>"><label>Nama<input name="name" required></label><label>Username<input name="username" required></label><label>Password minimal 12 karakter<input type="password" name="password" minlength="12" required></label><label>Ulangi password<input type="password" name="confirm" minlength="12" required></label><button class="btn">Buat admin</button></form></body></html>
