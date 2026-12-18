<?php
require __DIR__.'/config.php';
if(user()) go(user()['role']==='admin'?'admin.php':'shop.php');
$error=''; if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); 
$name=trim($_POST['username']??'');
$q=$pdo->prepare('SELECT id,username,password_hash,role FROM users WHERE username=?');
$q->execute([$name]);
$u=$q->fetch(); 
if($u && password_verify($_POST['password']??'', $u['password_hash'])){ session_regenerate_id(true);
$_SESSION['user']=['id'=>(int)$u['id'],'username'=>$u['username'],'role'=>$u['role']]; go($u['role']==='admin'?'admin.php':'shop.php'); } $error='اسم المستخدم أو كلمة المرور غير صحيحة.'; }
layout_start('تسجيل الدخول'); ?>

<main class="login-shell">
    <section class="login-art">
        <div class="art-orb"></div>
        <div class="art-copy">
            <span class="eyebrow">اختيارات صنعت بعناية</span>
            <h1>تفاصيل صغيرة،<br>تبهج يومك.</h1>
            <p>اكتشف منتجات مختارة بعناية، واجعل لكل يوم لمسته الخاصة.</p>
            </div><div class="art-leaf">✦</div></section><section class="login-panel">
                <div class="login-form"><div class="brand large">
                    <span class="brand-mark">س</span>
                    <span>سُلاف<small>متجر التفاصيل الجميلة</small></span>
                </div>
                <h2>أهلاً بعودتك</h2>
                <p class="muted">سجّل الدخول للمتابعة إلى حسابك.</p>
                <?php if($error):?>
                <div class="alert alert-error"><?=h($error)?></div>
                <?php endif?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
                    <label>اسم المستخدم<div class="input-wrap"><span>◉</span><input name="username" required autocomplete="username" placeholder="أدخل اسم المستخدم"></div></label>
                    <label>كلمة المرور<div class="input-wrap"><span>⌑</span><input id="password" type="password" name="password" required autocomplete="current-password" placeholder="أدخل كلمة المرور"><button class="show-pass" type="button" data-toggle-password="password">إظهار</button></div></label>
                    <button class="btn btn-primary btn-block" type="submit">تسجيل الدخول <span>←</span></button></form></div></section></main><?php layout_end();