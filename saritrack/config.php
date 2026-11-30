<?php
session_start();date_default_timezone_set('Asia/Manila');
$pdo=new PDO('mysql:host=localhost;dbname=saritrack;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function peso($n){return '₱'.number_format((float)$n,2);}
function is_owner(){return ($_SESSION['u']['role']??'')==='owner';}
function need_login(){if(empty($_SESSION['u'])){header('Location: login.php');exit;}}
function need_owner(){need_login();if(!is_owner()){http_response_code(403);exit('Owner access only.');}}
function flash($m=null){if($m!==null){$_SESSION['f']=$m;return;}$m=$_SESSION['f']??'';unset($_SESSION['f']);return $m;}
function steps($n){$l=['Login / Access','Browse Items','Add to Cart','Checkout','Receive Receipt'];echo '<ol class="steps">';foreach($l as $i=>$t)echo '<li class="'.($i+1===$n?'on':($i+1<$n?'done':'')).'"><i>'.($i+1).'</i><span>'.$t.'</span></li>';echo '</ol>';}
function cart_count(){return array_sum($_SESSION['cart']??[]);}
