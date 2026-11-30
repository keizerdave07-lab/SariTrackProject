<?php require 'layout.php';
$cart=$_SESSION['cart']??[];if(!$cart){flash('Your cart is empty.');header('Location: browse.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{$type=($_POST['payment_type']??'')==='utang'?'utang':'cash';$pdo->beginTransaction();$cid=null;
  if($type==='utang'){$nc=trim($_POST['new_customer']??'');
   if($nc){$pdo->prepare("INSERT INTO customers(name) VALUES(?)")->execute([$nc]);$cid=$pdo->lastInsertId();}else $cid=(int)($_POST['customer_id']??0);
   if(!$cid)throw new Exception('Choose or add a customer for utang.');}
  $pdo->prepare("INSERT INTO sales(payment_type,user_id,customer_id) VALUES(?,?,?)")->execute([$type,$_SESSION['u']['user_id'],$cid]);$sid=$pdo->lastInsertId();$tot=0;$prof=0;
  foreach($cart as $pid=>$q){$q=(int)$q;$s=$pdo->prepare("SELECT * FROM products WHERE product_id=? FOR UPDATE");$s->execute([(int)$pid]);$p=$s->fetch();
   if(!$p||$q<1||$q>$p['stock'])throw new Exception('Not enough stock for '.($p['name']??'an item').'.');
   $sub=$p['price']*$q;$tot+=$sub;$prof+=($p['price']-$p['cost'])*$q;
   $pdo->prepare("INSERT INTO sale_items(sale_id,product_id,quantity,unit_price,subtotal) VALUES(?,?,?,?,?)")->execute([$sid,$p['product_id'],$q,$p['price'],$sub]);
   $pdo->prepare("UPDATE products SET stock=stock-? WHERE product_id=?")->execute([$q,$p['product_id']]);}
  $pdo->prepare("UPDATE sales SET total=?,profit=? WHERE sale_id=?")->execute([$tot,$prof,$sid]);
  if($type==='utang')$pdo->prepare("INSERT INTO utang(customer_id,sale_id,amount,balance) VALUES(?,?,?,?)")->execute([$cid,$sid,$tot,$tot]);
  $pdo->commit();$_SESSION['cart']=[];header('Location: receipt.php?id='.$sid);exit;
 }catch(Exception $x){if($pdo->inTransaction())$pdo->rollBack();flash($x->getMessage());}}
$lines=[];$tot=0;foreach($cart as $id=>$q){$s=$pdo->prepare("SELECT * FROM products WHERE product_id=?");$s->execute([$id]);if($p=$s->fetch()){$p['q']=$q;$tot+=$p['price']*$q;$lines[]=$p;}}
$cs=$pdo->query("SELECT customer_id,name FROM customers ORDER BY name")->fetchAll();
head('Checkout',4);?>
<div class="pos"><div class="card"><h2>Order summary</h2><?php foreach($lines as $p):?><p class="row"><?=$p['q']?> × <?=e($p['name'])?><b style="margin-left:auto"><?=peso($p['price']*$p['q'])?></b></p><?php endforeach;?><div class="tot"><?=peso($tot)?></div><a href="cart.php">Edit cart</a></div>
<form method="post" class="card" data-confirm="Confirm the purchase and complete the sale?"><h2>Confirm purchase</h2><label>Payment</label><select name="payment_type" id="pt"><option value="cash">Cash</option><option value="utang">Utang (credit)</option></select>
<div id="ub" hidden><label>Customer</label><select name="customer_id"><option value="">Select customer</option><?php foreach($cs as $c):?><option value="<?=$c['customer_id']?>"><?=e($c['name'])?></option><?php endforeach;?></select><input name="new_customer" placeholder="or new customer name"></div>
<button class="btn">Complete sale</button></form></div>
<?php foot();
