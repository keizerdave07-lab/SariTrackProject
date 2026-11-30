<?php require 'config.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){$s=$pdo->prepare("SELECT * FROM users WHERE username=?");$s->execute([trim($_POST['username'])]);$u=$s->fetch();
 if($u&&password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION['u']=$u;header('Location: browse.php');exit;}$err='Wrong username or password.';}
$boxes=[[40,'#c3272e'],[53,'#f2a900'],[66,'#2563eb'],[45,'#16a34a'],[58,'#ffffff'],[71,'#fb923c'],[50,'#c3272e'],[63,'#f2a900'],[42,'#2563eb'],[55,'#16a34a'],[68,'#ffffff'],[47,'#fb923c'],[60,'#c3272e'],[73,'#f2a900']];?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Sari-Sari Store</title><link rel="stylesheet" href="assets/login-v2.css"></head>
<body><div class="awning" aria-hidden="true"><?php for($i=0;$i<16;$i++):?><i></i><?php endfor;?></div>
<main><form method="post" class="card">
 <div class="logo">S</div>
 <div class="head"><h1>Sari-Sari Store</h1><p>Kumusta! Log in to start selling.</p></div>
 <div class="roles" role="group" aria-label="Sign in as"><button type="button" class="on" data-user="owner">Store Owner</button><button type="button" data-user="helper">Store Helper</button></div>
 <?php if($err):?><p class="err"><?=e($err)?></p><?php endif;?>
 <div class="field"><label for="u">Username</label><input id="u" name="username" placeholder="Enter your username" required autofocus></div>
 <div class="field"><label for="p">Password</label><input id="p" name="password" type="password" placeholder="Enter your password" required></div>
 <button class="go">Log in</button>
 <div class="step"><span></span>Step 1 of 5 · Login / Access</div>
</form></main>
<div class="shelf" aria-hidden="true"><div class="items"><?php foreach($boxes as [$h,$c]):?><b style="height:<?=$h?>px;background:<?=$c?>"></b><?php endforeach;?></div><div class="strip"></div><div class="base"></div></div>
<script>document.querySelectorAll('.roles button').forEach(function(b){b.addEventListener('click',function(){document.querySelectorAll('.roles button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');document.getElementById('u').value=b.dataset.user;document.getElementById('p').focus()})});</script>
</body></html>
