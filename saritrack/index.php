<?php require 'layout.php';
$s=$pdo->query("SELECT COALESCE(SUM(CASE WHEN DATE(sale_date)=CURDATE() THEN total END),0) t,COALESCE(SUM(CASE WHEN DATE(sale_date)=CURDATE()-INTERVAL 1 DAY THEN total END),0) y FROM sales")->fetch();
$pct=$s['y']>0?round(($s['t']-$s['y'])/$s['y']*100):null;
$st=$pdo->query("SELECT COALESCE(SUM(stock),0) u,COUNT(*) n,COALESCE(SUM(stock<=reorder_level),0) low FROM products")->fetch();
$recent=$pdo->query("SELECT s.sale_date,p.name,si.quantity,si.subtotal FROM sale_items si JOIN sales s USING(sale_id) JOIN products p USING(product_id) ORDER BY s.sale_id DESC,si.sale_item_id DESC LIMIT 8")->fetchAll();
$al=$pdo->query("SELECT name,category,stock,reorder_level,expiry_date FROM products ORDER BY (stock<=reorder_level) DESC,stock LIMIT 7")->fetchAll();
$mon=date('Y-m-d',strtotime('monday this week'));$sun=date('Y-m-d',strtotime('sunday this week'));
$q=$pdo->prepare("SELECT DATE(sale_date) d,SUM(total) t FROM sales WHERE DATE(sale_date) BETWEEN ? AND ? GROUP BY d");$q->execute([$mon,$sun]);$wk=$q->fetchAll(PDO::FETCH_KEY_PAIR);
$days=[];for($i=0;$i<7;$i++){$d=date('Y-m-d',strtotime("$mon +$i day"));$days[]=[date('D',strtotime($d)),(float)($wk[$d]??0)];}
$step=max(100,(int)(ceil(max(array_column($days,1))/3/100)*100));$top=$step*3;
function thumb($c){$c=strtolower($c);foreach(['drink'=>'D','noodle'=>'N','grocer'=>'G','hygiene'=>'S','snack'=>'S','candy'=>'C'] as $k=>$v)if(strpos($c,$k)!==false)return $v;return '📦';}
function badge($p){return $p['stock']<1?'<span class="tag bad">Out of Stock</span>':($p['stock']<=$p['reorder_level']?'<span class="tag warn">Low Stock</span>':'<span class="tag ok">In Stock</span>');}
function expt($p){if(!$p['expiry_date'])return '';$t=date('Y-m-d');return $p['expiry_date']<$t?'<span class="tag bad">Expired</span>':($p['expiry_date']<=date('Y-m-d',strtotime('+30 days'))?'<span class="tag warn">Exp '.e($p['expiry_date']).'</span>':'');}
$h=(int)date('G');$g=$h<12?'Good morning':($h<18?'Good afternoon':'Good evening');$o=is_owner();
head('Dashboard');?>
<div class="dash"><div class="greet"><h2 class="hi"><?=$g?>, <?=e($_SESSION['u']['name'])?></h2><p class="mute sub">Here’s what’s happening with your store today.</p></div>
<div class="cards3">
<div class="card stat3"><i class="ic blue"><?=ic('cart')?></i><div><span class="lab">Sales Today</span><div class="big"><?=peso($s['t'])?></div></div><div class="delta <?=($pct!==null&&$pct<0)?'dn':''?>"><?=$pct===null?'—':(($pct>=0?'↑ ':'↓ ').abs($pct).'%')?><small>vs yesterday</small></div></div>
<div class="card stat3"><i class="ic green"><?=ic('box')?></i><div><span class="lab">Items in Stock</span><div class="big"><?=number_format($st['u'])?></div></div><div class="delta"><?=$st['n']?><small>products</small></div></div>
<div class="card stat3"><i class="ic red"><?=ic('warn')?></i><div><span class="lab">Low Stock Alerts</span><div class="big"><?=$st['low']?></div><span class="need <?=$st['low']?'':'okk'?>"><?=$st['low']?'Needs attention':'All good'?></span></div></div></div>
<div class="cols"><div class="card"><div class="ch"><h2>Recent Sales</h2><a class="more" href="<?=$o?'reports.php':'browse.php'?>">View all sales →</a></div>
<div class="tbl"><div class="tr h"><span>Date</span><span>Product</span><span>Qty</span><span>Amount</span></div>
<?php foreach($recent as $r):?><div class="tr"><span><?=date('M j, Y',strtotime($r['sale_date']))?></span><span><?=e($r['name'])?></span><span><?=$r['quantity']?></span><span><?=peso($r['subtotal'])?></span></div><?php endforeach;
for($k=0;$k<max(0,6-count($recent));$k++):?><div class="tr"><?php if($k===0&&!$recent):?><span class="mute" style="grid-column:1/-1">No sales yet. Record your first sale.</span><?php endif;?></div><?php endfor;?></div></div>
<div class="card"><div class="ch"><h2>Stock Alerts</h2></div><div class="alist"><?php foreach($al as $p):?><div class="al"><i class="thumb"><?=thumb($p['category'])?></i><span class="nm"><?=e($p['name'])?><?=expt($p)?></span><span class="left"><?=$p['stock']?> left</span><?=badge($p)?></div><?php endforeach;
for($k=0;$k<max(0,5-count($al));$k++):?><div class="al"></div><?php endfor;?></div></div></div>
<div class="cols"><div class="card"><div class="ch"><h2>Weekly Sales</h2><span class="mute"><?=date('M j',strtotime($mon))?> – <?=date('M j',strtotime($sun))?></span></div>
<div class="chart"><?php for($i=0;$i<=3;$i++):?><div class="gl <?=$i?'':'base'?>" style="bottom:<?=$i*100/3?>%"><small><?=number_format($step*$i)?></small></div><?php endfor;?>
<div class="bars"><?php foreach($days as [$l,$v]):?><div class="bc"><div class="bar" style="height:<?=round($v/$top*100,1)?>%" title="<?=peso($v)?>"></div><small><?=$l?></small></div><?php endforeach;?></div></div></div>
<div class="card"><div class="ch"><h2>Quick Actions</h2></div><div class="qa">
<a href="browse.php"><i class="ti blue"><?=ic('cart')?></i><b>Record a Sale</b><small>Add a new sale transaction</small></a>
<a href="products.php"><i class="ti green"><?=ic('box')?></i><b><?=$o?'Add Product':'View Stock'?></b><small><?=$o?'Add new item to inventory':'Check items in inventory'?></small></a>
<?php if($o):?><a href="reports.php"><i class="ti purple"><?=ic('chart')?></i><b>View Reports</b><small>Check sales and inventory reports</small></a><?php else:?><a href="utang.php"><i class="ti purple"><?=ic('book')?></i><b>Utang</b><small>Record credit and payments</small></a><?php endif;?></div></div></div></div>
<?php foot();
