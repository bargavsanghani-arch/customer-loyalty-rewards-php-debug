<?php
$pageTitle='Redeem box code';require __DIR__.'/_header.php';$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$code=strtoupper(trim((string)($_POST['code']??'')));$code=preg_replace('/[\s-]/','',$code);
 if(!preg_match('/^[A-Z0-9]{32}$/',$code)){$error='Enter a valid 32-character code.';}
 else{
  $pdo=db();
  try{$pdo->beginTransaction();$s=$pdo->prepare("SELECT rc.id,rc.status,p.product_name,p.points_per_box FROM reward_codes rc JOIN products p ON p.id=rc.product_id WHERE rc.code_hash=? FOR UPDATE");$s->execute([hash('sha256',$code)]);$row=$s->fetch();
   if(!$row||$row['status']!=='unused'){$pdo->rollBack();$error='This code is invalid, already used, or no longer active.';}
   else{$u=$pdo->prepare("UPDATE reward_codes SET status='redeemed',redeemed_by=?,redeemed_at=NOW() WHERE id=? AND status='unused'");$u->execute([(int)$_SESSION['customer_id'],(int)$row['id']]);if($u->rowCount()!==1)throw new RuntimeException('Code could not be claimed.');$l=$pdo->prepare("INSERT INTO points_ledger(customer_id,points_change,entry_type,description,reward_code_id) VALUES(?,?,'earn',?,?)");$l->execute([(int)$_SESSION['customer_id'],(int)$row['points_per_box'],'Points earned from '.$row['product_name'],(int)$row['id']]);$pdo->commit();$success='Success! You earned '.(int)$row['points_per_box'].' points.';}
  }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();error_log('Code redemption error: '.$ex->getMessage());$error='Unable to redeem this code. Please try again.';}
 }
}
?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="panel p-lg-5"><div class="eyebrow">PURCHASE VERIFICATION</div><h1 class="h3 fw-bold mt-2">Redeem your box code</h1><p class="text-secondary">Scratch or open the code label inside your product box. Enter the unique code below to add points to your account.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="alert alert-success"><?=e($success)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label class="form-label fw-semibold">Unique product code</label><input class="form-control form-control-lg code-input" name="code" maxlength="24" minlength="12" placeholder="XXXX XXXX XXXX" autocomplete="off" required><div class="form-text mb-4">Use letters and numbers only. Spaces and hyphens are ignored.</div><button class="btn btn-primary btn-lg w-100">Verify code & earn points</button></form><div class="security-note mt-4"><strong>One code, one reward.</strong><br>Each printed code can be redeemed once only, and the system checks it against the factory's issued-code register.</div></div></div></div>
<?php require __DIR__.'/_footer.php';?>
