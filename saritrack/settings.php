<?php require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['act']??'')==='mine'){$s=$pdo->prepare("SELECT password FROM users WHERE user_id=?");$s->execute([$_SESSION['u']['user_id']]);
  if(!password_verify($_POST['current'],$s->fetchColumn()))flash('Your current password is wrong.');
  elseif(strlen($_POST['new'])<6||$_POST['new']!==$_POST['confirm'])flash('New password must be 6+ characters and match the confirmation.');
  else{$pdo->prepare("UPDATE users SET password=? WHERE user_id=?")->execute([password_hash($_POST['new'],PASSWORD_DEFAULT),$_SESSION['u']['user_id']]);flash('Password changed.');}}
 elseif(is_owner()&&strlen($_POST['helper_new']??'')>=6){$pdo->prepare("UPDATE users SET password=? WHERE role='helper'")->execute([password_hash($_POST['helper_new'],PASSWORD_DEFAULT)]);flash('Helper password reset.');}
 else flash('Password must be at least 6 characters.');
 header('Location: settings.php');exit;}
head('Settings');?>
<div class="grid"><form method="post" class="card"><h2>Change my password</h2><input type="hidden" name="act" value="mine"><label>Current password</label><input type="password" name="current" required><label>New password</label><input type="password" name="new" minlength="6" required><label>Confirm new password</label><input type="password" name="confirm" required><button class="btn">Save password</button></form>
<?php if(is_owner()):?><form method="post" class="card" data-confirm="Reset the helper password?"><h2>Reset helper password</h2><p class="mute">Use this when the Store Helper forgets the password.</p><label>New helper password</label><input type="password" name="helper_new" minlength="6" required><button class="btn">Reset helper password</button></form><?php endif;?></div>
<?php foot();
