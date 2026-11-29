<?php
function e($v): string { return htmlspecialchars((string)($v??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function url(string $p=''): string { global $config; return rtrim($config['base_url']??'','/').'/'.ltrim($p,'/'); }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',(string)($_POST['csrf']??''))){http_response_code(403);exit('Token tidak valid. Muat ulang halaman.');} }
function admin_only(): void { if(empty($_SESSION['admin_id'])){header('Location: '.url('admin/login.php'));exit;} }
