<?php
declare(strict_types=1);
session_start();
const DB_HOST = '127.0.0.1';
const DB_NAME = 'noor_store';
const DB_USER = 'root';
const DB_PASS = '';
try { $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]); }
catch (PDOException $e) { http_response_code(500); exit('تعذر الاتصال بقاعدة البيانات. استورد ملف database/schema.sql وتحقق من إعدادات config.php.'); }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(419); exit('انتهت صلاحية الطلب. أعد تحميل الصفحة.'); } }
function user(): ?array { return $_SESSION['user']??null; }
function require_login(): void { if(!user()){ header('Location: login.php'); exit; } }
function require_admin(): void { require_login(); if(user()['role']!=='admin'){ http_response_code(403); exit('ليس لديك صلاحية للوصول.'); } }
function flash(string $msg,string $type='success'): void { $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function go(string $url): never { header('Location: '.$url); exit; }
function image_url(?string $name): string { return $name ? 'uploads/'.rawurlencode($name) : 'assets/placeholder.svg'; }
function layout_start(string $title): void { $u=user(); $f=$_SESSION['flash']??null; unset($_SESSION['flash']); echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' | سُلاف</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"><script defer src="assets/js/app.js"></script></head><body>'; if($u){ echo '<header class="topbar"><a class="brand" href="'.($u['role']==='admin'?'admin.php':'shop.php').'"><span class="brand-mark">س</span><span>سُلاف<small>متجر التفاصيل الجميلة</small></span></a><div class="top-actions"><span class="welcome">مرحباً، '.h($u['username']).'</span><a class="btn btn-ghost btn-sm" href="logout.php">تسجيل الخروج</a></div></header>'; } if($f) echo '<div class="toast toast-'.h($f['type']).'" role="status">'.h($f['msg']).'</div>'; }
function layout_end(): void { echo '<footer class="footer">© '.date('Y').' سُلاف · متجر بسيط بتفاصيل أجمل</footer></body></html>'; }
function upload_image(array $file): ?string { if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null; if($file['error']!==UPLOAD_ERR_OK || $file['size']>3*1024*1024) throw new RuntimeException('اختر صورة لا يتجاوز حجمها 3 ميغابايت.'); $info=@getimagesize($file['tmp_name']); $mime=$info['mime']??''; $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null; if(!$ext) throw new RuntimeException('الصيغ المقبولة: JPG وPNG وWEBP.'); $name=bin2hex(random_bytes(16)).'.'.$ext; if(!move_uploaded_file($file['tmp_name'],__DIR__.'/uploads/'.$name)) throw new RuntimeException('تعذر حفظ الصورة.'); return $name; }
