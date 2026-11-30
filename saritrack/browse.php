<?php require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)$_POST['add'];$s=$pdo->prepare("SELECT name,stock FROM products WHERE product_id=?");$s->execute([$id]);$p=$s->fetch();$have=$_SESSION['cart'][$id]??0;
 if(!$p||$have+1>$p['stock'])flash('No more stock for '.($p['name']??'that item').'.');else{$_SESSION['cart'][$id]=$have+1;flash($p['name'].' added to cart.');}
 header('Location: browse.php?q='.urlencode($_POST['q']??''));exit;}
$q=trim($_GET['q']??'');$s=$pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY name");$s->execute(["%$q%"]);$rows=$s->fetchAll();
head('Browse items',2);?>
<form method="get" class="card row"><input name="q" value="<?=e($q)?>" placeholder="Search products"><button class="btn">Search</button><a class="btn ghost" href="cart.php">View cart (<?=cart_count()?>)</a></form>
<div class="items"><?php foreach($rows as $p):?><form method="post" class="item"><input type="hidden" name="q" value="<?=e($q)?>"><b><?=e($p['name'])?></b><span><?=e($p['category'])?></span><div class="price"><?=peso($p['price'])?></div>
<span class="<?=$p['stock']<=$p['reorder_level']?'low':''?>"><?=$p['stock']?> in stock</span><button name="add" value="<?=$p['product_id']?>" class="btn" <?=$p['stock']<1?'disabled':''?>>Add to cart</button></form><?php endforeach;?></div>
<?php if(!$rows):?><p class="card mute">No products found.</p><?php endif;foot();
