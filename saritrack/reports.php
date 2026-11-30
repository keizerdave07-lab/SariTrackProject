<?php require 'layout.php';need_owner();
$days=['day'=>0,'week'=>6,'month'=>29];$per=isset($days[$_GET['p']??''])?$_GET['p']:'day';$f='DATE_SUB(CURDATE(),INTERVAL '.$days[$per].' DAY)';
$t=$pdo->query("SELECT COUNT(*) n,COALESCE(SUM(total),0) s,COALESCE(SUM(profit),0) p FROM sales WHERE DATE(sale_date)>=$f")->fetch();
$top=$pdo->query("SELECT p.name,SUM(si.quantity) q FROM sale_items si JOIN sales s USING(sale_id) JOIN products p USING(product_id) WHERE DATE(s.sale_date)>=$f GROUP BY p.product_id ORDER BY q DESC LIMIT 5")->fetchAll();
$tx=$pdo->query("SELECT s.*,u.name uname FROM sales s JOIN users u USING(user_id) WHERE DATE(sale_date)>=$f ORDER BY sale_id DESC")->fetchAll();
head('Reports');?>
<div class="card"><form method="get"><label>Period</label><select name="p" onchange="this.form.submit()"><?php foreach(['day'=>'Today','week'=>'Last 7 days','month'=>'Last 30 days'] as $k=>$l):?><option value="<?=$k?>" <?=$per===$k?'selected':''?>><?=$l?></option><?php endforeach;?></select></form></div>
<div class="grid"><div class="card"><span class="mute">Sales (<?=$t['n']?>)</span><div class="stat"><?=peso($t['s'])?></div></div><div class="card"><span class="mute">Profit</span><div class="stat"><?=peso($t['p'])?></div></div></div>
<div class="card"><h2>Best sellers</h2><?php foreach($top as $i=>$r):?><p><?=$i+1?>. <?=e($r['name'])?> <b><?=$r['q']?> sold</b></p><?php endforeach;if(!$top):?><p class="mute">No sales in this period yet.</p><?php endif;?></div>
<div class="card tw"><h2>Transactions</h2><table><tr><th>Date</th><th>By</th><th>Type</th><th>Total</th></tr><?php foreach($tx as $r):?><tr><td><?=e($r['sale_date'])?></td><td><?=e($r['uname'])?></td><td><?=e($r['payment_type'])?></td><td><?=peso($r['total'])?></td></tr><?php endforeach;?></table></div>
<?php foot();
