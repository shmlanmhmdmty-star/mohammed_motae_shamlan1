<?php
require __DIR__.'/config.php';
 if(!user()) go('login.php'); go(user()['role']==='admin'?'admin.php':'shop.php');
