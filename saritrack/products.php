<?php require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){need_owner();
 try{if(isset($_POST['delete'])){$pdo->prepare("DELETE FROM products WHERE product_id=?")->execute([(int)$_POST['delete']]);flash('Product deleted.');}
 else{$d=[trim($_POST['name']),trim($_POST['category'])?:'Others',(float)$_POST['price'],(float)$_POST['cost'],(int)$_POST['stock'],(int)$_POST['reorder_level'],$_POST['expiry_date']?:null];
  if($d[0]===''||$d[2]<=0)throw new Exception('Enter a name and a price above 0.');
  if(!empty($_POST['id'])){$d[]=(int)$_POST['id'];$pdo->prepare("UPDATE products SET name=?,category=?,price=?,cost=?,stock=?,reorder_level=?,expiry_date=? WHERE product_id=?")->execute($d);}
  else $pdo->prepare("INSERT INTO products(name,category,price,cost,stock,reorder_level,expiry_date) VALUES(?,?,?,?,?,?,?)")->execute($d);
  flash('Product saved.');}}
 catch(PDOException $x){flash('Cannot delete: this product has sales history.');}catch(Exception $x){flash($x->getMessage());}
 header('Location: products.php');exit;}
$ed=null;if(is_owner()&&isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM products WHERE product_id=?");$s->execute([(int)$_GET['edit']]);$ed=$s->fetch();}
$rows=$pdo->query("SELECT * FROM products ORDER BY name")->fetchAll();$today=date('Y-m-d');
head('Products');
if(is_owner()):?><form method="post" class="card"><h2><?=$ed?'Edit product':'Add product'?></h2><input type="hidden" name="id" value="<?=e($ed['product_id']??'')?>"><div class="f">
<div><label>Name</label><input name="name" value="<?=e($ed['name']??'')?>" required></div><div><label>Category</label><input name="category" value="<?=e($ed['category']??'')?>"></div>
<div><label>Price</label><input name="price" type="number" step="0.01" min="0.01" value="<?=e($ed['price']??'')?>" required></div><div><label>Cost</label><input name="cost" type="number" step="0.01" min="0" value="<?=e($ed['cost']??'0')?>"></div>
<div><label>Stock</label><input name="stock" type="number" min="0" value="<?=e($ed['stock']??'0')?>"></div><div><label>Reorder level</label><input name="reorder_level" type="number" min="0" value="<?=e($ed['reorder_level']??'5')?>"></div>
<div><label>Expiry date</label><input name="expiry_date" type="date" value="<?=e($ed['expiry_date']??'')?>"></div></div><button class="btn">Save product</button> <?php if($ed):?><a href="products.php" class="btn ghost">Cancel</a><?php endif;?></form><?php endif;?>
<div class="card tw"><h2>Products</h2><table><tr><th>Item</th><th>Price</th><th>Stock</th><th>Expiry</th><?php if(is_owner()):?><th></th><?php endif;?></tr>
<?php foreach($rows as $p):?><tr><td><?=e($p['name'])?><div class="mute"><?=e($p['category'])?></div></td><td><?=peso($p['price'])?></td><td><?=$p['stock']<=$p['reorder_level']?'<span class="tag bad">'.$p['stock'].'</span>':$p['stock']?></td>
<td><?=!$p['expiry_date']?'-':($p['expiry_date']<$today?'<span class="tag bad">Expired</span>':e($p['expiry_date']))?></td>
<?php if(is_owner()):?><td><a href="?edit=<?=$p['product_id']?>" class="btn ghost sm">Edit</a> <form method="post" class="inline" data-confirm="Delete this product?"><button name="delete" value="<?=$p['product_id']?>" class="btn ghost sm">Delete</button></form></td><?php endif;?></tr><?php endforeach;?></table>
<?php if(!is_owner()):?><p class="mute">Helpers can view stock. Only the owner can change items and prices.</p><?php endif;?></div>
<?php foot();
