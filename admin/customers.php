<?php
$pageTitle='Customers';require __DIR__.'/_header.php';$rows=db()->query("SELECT c.id,c.full_name,c.email,c.phone,c.created_at,COALESCE(SUM(pl.points_change),0) balance FROM customers c LEFT JOIN points_ledger pl ON pl.customer_id=c.id GROUP BY c.id ORDER BY c.id DESC")->fetchAll();
?>
<div class="eyebrow">MEMBERS</div><h1 class="h2 fw-bold mb-4">Customer accounts</h1><div class="panel"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Points balance</th><th>Joined</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td class="fw-semibold"><?=e($r['full_name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['phone'])?></td><td><?=number_format((int)$r['balance'])?></td><td><?=e($r['created_at'])?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="5">No customers registered.</td></tr><?php endif;?></tbody></table></div></div>
<?php require __DIR__.'/_footer.php';?>
