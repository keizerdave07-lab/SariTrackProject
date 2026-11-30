<?php require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(isset($_POST['add_name'])){if(trim($_POST['add_name'])!==''){$pdo->prepare("INSERT INTO customers(name,contact) VALUES(?,?)")->execute([trim($_POST['add_name']),trim($_POST['contact'])]);flash('Customer added.');}}
 else{$cid=(int)$_POST['customer_id'];$a=round((float)$_POST['amount'],2);
  $b=$pdo->prepare("SELECT COALESCE(SUM(balance),0) FROM utang WHERE customer_id=?");$b->execute([$cid]);$b=$b->fetchColumn();
  if($a<=0||$a>$b)flash('Enter an amount from 0.01 up to '.peso($b).'.');
  else{$pdo->beginTransaction();$r=$pdo->prepare("SELECT * FROM utang WHERE customer_id=? AND balance>0 ORDER BY utang_id");$r->execute([$cid]);
   foreach($r->fetchAll() as $u){if($a<=0)break;$t=min($a,$u['balance']);$a-=$t;
    $pdo->prepare("INSERT INTO payments(utang_id,amount) VALUES(?,?)")->execute([$u['utang_id'],$t]);
    $pdo->prepare("UPDATE utang SET balance=balance-?,status=IF(balance-?<=0,'paid','unpaid') WHERE utang_id=?")->execute([$t,$t,$u['utang_id']]);}
   $pdo->commit();flash('Payment recorded.');}}
 header('Location: utang.php');exit;}
$rows=$pdo->query("SELECT c.*,COALESCE(SUM(u.balance),0) bal FROM customers c LEFT JOIN utang u ON u.customer_id=c.customer_id GROUP BY c.customer_id ORDER BY bal DESC,c.name")->fetchAll();
head('Utang');?>
<form method="post" class="card"><h2>Add customer</h2><div class="f"><input name="add_name" placeholder="Name" required><input name="contact" placeholder="Contact (optional)"></div><button class="btn">Add customer</button></form>
<?php foreach($rows as $c):?><div class="card"><div class="row"><b><?=e($c['name'])?></b> <span class="mute"><?=e($c['contact'])?></span><span class="stat"><?=peso($c['bal'])?></span></div>
<?php if($c['bal']>0):?><form method="post" class="row" data-confirm="Record this payment?"><input type="hidden" name="customer_id" value="<?=$c['customer_id']?>"><input name="amount" type="number" step="0.01" min="0.01" max="<?=$c['bal']?>" placeholder="Payment amount" required><button class="btn">Record payment</button></form><?php else:?><span class="tag ok">Fully paid</span><?php endif;?></div><?php endforeach;?>
<?php foot();
