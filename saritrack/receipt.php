<?php require 'layout.php';
$s=$pdo->prepare("SELECT s.*,u.name uname,c.name cname FROM sales s JOIN users u USING(user_id) LEFT JOIN customers c USING(customer_id) WHERE sale_id=?");$s->execute([(int)($_GET['id']??0)]);$sale=$s->fetch();
if(!$sale){header('Location: browse.php');exit;}
$i=$pdo->prepare("SELECT si.*,p.name FROM sale_items si JOIN products p USING(product_id) WHERE sale_id=?");$i->execute([$sale['sale_id']]);$items=$i->fetchAll();
head('Receipt',5);?>
<div class="card receipt"><h2>🏪 Sari-Sari Store</h2><p class="mute">Receipt #<?=str_pad($sale['sale_id'],5,'0',STR_PAD_LEFT)?> · <?=e($sale['sale_date'])?><br>Served by <?=e($sale['uname'])?></p>
<table><?php foreach($items as $r):?><tr><td><?=$r['quantity']?> × <?=e($r['name'])?></td><td><?=peso($r['subtotal'])?></td></tr><?php endforeach;?></table>
<div class="tot"><?=peso($sale['total'])?></div><p>Payment: <b><?=e($sale['payment_type'])?></b><?=$sale['cname']?' — charged to '.e($sale['cname']):''?></p><p class="ok tag">Transaction recorded. Thank you!</p></div>
<div class="row noprint"><button class="btn" onclick="window.print()">Print receipt</button><a class="btn ghost" href="browse.php">New sale</a><a class="btn ghost" href="index.php">Dashboard</a></div>
<?php foot();
