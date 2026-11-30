<?php require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)($_POST['id']??0);$a=$_POST['act']??'';
 if($a==='clear')$_SESSION['cart']=[];
 elseif($a==='del')unset($_SESSION['cart'][$id]);
 elseif(isset($_SESSION['cart'][$id])){$s=$pdo->prepare("SELECT stock FROM products WHERE product_id=?");$s->execute([$id]);$st=(int)$s->fetchColumn();
  $n=$_SESSION['cart'][$id]+($a==='inc'?1:-1);if($n<1)unset($_SESSION['cart'][$id]);elseif($n>$st)flash('Not enough stock.');else $_SESSION['cart'][$id]=$n;}
 header('Location: cart.php');exit;}
$lines=[];$tot=0;foreach($_SESSION['cart']??[] as $id=>$q){$s=$pdo->prepare("SELECT * FROM products WHERE product_id=?");$s->execute([$id]);if($p=$s->fetch()){$p['q']=$q;$tot+=$p['price']*$q;$lines[]=$p;}}
head('Cart',3);?>
<div class="card tw"><h2>Your cart</h2><?php if(!$lines):?><p class="mute">Your cart is empty. <a href="browse.php">Browse items</a></p><?php else:?>
<table><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr><?php foreach($lines as $p):?><tr><td><?=e($p['name'])?></td><td><?=peso($p['price'])?></td>
<td><form method="post" class="inline"><input type="hidden" name="id" value="<?=$p['product_id']?>"><button name="act" value="dec" class="btn ghost sm">−</button> <b><?=$p['q']?></b> <button name="act" value="inc" class="btn ghost sm">+</button></form></td>
<td><?=peso($p['price']*$p['q'])?></td><td><form method="post" class="inline"><input type="hidden" name="id" value="<?=$p['product_id']?>"><button name="act" value="del" class="btn ghost sm">Remove</button></form></td></tr><?php endforeach;?></table>
<div class="tot">Total: <?=peso($tot)?></div><div class="row"><a class="btn ghost" href="browse.php">Add more items</a><form method="post" class="inline" data-confirm="Empty the cart?"><button name="act" value="clear" class="btn ghost">Clear cart</button></form><a class="btn" href="checkout.php">Proceed to checkout</a></div><?php endif;?></div>
<?php foot();
