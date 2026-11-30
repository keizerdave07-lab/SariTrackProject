<?php require 'config.php';
if($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()>0)exit('Already installed. Delete install.php.');
$s=$pdo->prepare("INSERT INTO users(name,username,role,password) VALUES(?,?,?,?)");
$s->execute(['Store Owner','owner','owner',password_hash('owner123',PASSWORD_DEFAULT)]);
$s->execute(['Store Helper','helper','helper',password_hash('helper123',PASSWORD_DEFAULT)]);
echo 'Done. Login: owner / owner123 and helper / helper123. Now delete install.php.';
