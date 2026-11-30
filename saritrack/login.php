<?php require 'config.php';$err='';$last=$_COOKIE['st_user']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){$s=$pdo->prepare("SELECT * FROM users WHERE username=?");$s->execute([trim($_POST['username'])]);$u=$s->fetch();
 if($u&&password_verify($_POST['password'],$u['password'])){
  setcookie('st_user',!empty($_POST['remember'])?$u['username']:'',['expires'=>!empty($_POST['remember'])?time()+2592000:time()-3600,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);
  session_regenerate_id(true);$_SESSION['u']=$u;header('Location: browse.php');exit;}
 $err='Wrong username or password.';$last=trim($_POST['username']);}
$cols=['#c3272e','#f2a900','#2563eb','#16a34a','#ffffff','#fb923c'];?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Sari-Sari Store</title><link rel="stylesheet" href="assets/login.css"></head>
<body>
<section class="brand"><div class="shop" aria-hidden="true">
 <div class="sign">SARI-SARI STORE</div>
 <?php for($i=0;$i<8;$i++):$c=$i%2?'#ffffff':'#c3272e';?><i class="st" style="left:<?=$i*65?>px;background:<?=$c?>"><u style="background:<?=$c?>"></u></i><?php endfor;?>
 <div class="body"></div><div class="win"></div>
 <?php foreach([206,268,330] as $r=>$sy):?><div class="shelf" style="top:<?=$sy?>px"></div><?php for($i=0;$i<9;$i++):$h=28+(($i*7+$r*11)%22);?><b style="left:<?=56+$i*32?>px;top:<?=$sy-$h?>px;height:<?=$h?>px;background:<?=$cols[($i+$r*2)%6]?>"></b><?php endfor;endforeach;?>
 <div class="slab"></div><div class="counter"></div><div class="open">OPEN</div></div>
 <h2>Run your sari-sari store with ease.</h2><p>Track stock, record sales, and keep every utang in one place.</p>
 <div class="chips"><span>Low-stock alerts</span><span>Quick sales</span><span>Utang ledger</span></div></section>
<section class="form"><form method="post" class="card">
 <div class="lb"><i>S</i><div><b>Sari-Sari Store</b><small>Inventory &amp; Sales System</small></div></div>
 <div class="bars"><span class="on"></span><span></span><span></span><span></span><span></span></div><div class="cap">Step 1 of 5 · Login / Access</div>
 <div><h1>Welcome back</h1><p class="sub">Log in to manage your store.</p></div>
 <?php if($err):?><p class="err"><?=e($err)?></p><?php endif;?>
 <div class="fld"><label for="u">Username</label><div class="inp"><input id="u" name="username" value="<?=e($last)?>" placeholder="Enter your username" required <?=$last?'':'autofocus'?>></div></div>
 <div class="fld"><label for="p">Password</label><div class="inp"><input id="p" name="password" type="password" placeholder="Enter your password" required <?=$last?'autofocus':''?>><button type="button" id="sh">Show</button></div></div>
 <div class="opts"><label class="rm"><input type="checkbox" name="remember" <?=$last?'checked':''?>> Remember me</label><button type="button" id="fg" class="lnk">Forgot password?</button></div>
 <p class="hint" id="hint" hidden>Forgot your password? Please ask the Store Owner to reset it for you.</p>
 <button class="go">Log in</button>
 <p class="note">For the Store Owner and Store Helper only. Ask the owner if you need an account.</p>
</form></section>
<script>var p=document.getElementById('p'),s=document.getElementById('sh');s.onclick=function(){p.type=p.type==='password'?'text':'password';s.textContent=p.type==='password'?'Show':'Hide'};document.getElementById('fg').onclick=function(){var h=document.getElementById('hint');h.hidden=!h.hidden};</script>
</body></html>
