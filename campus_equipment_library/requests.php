<?php
require_once "config.php";
requireLogin();$pageTitle="Requests";
$stmt=$conn->prepare("SELECT b.*,e.equipment_name,e.owner_id,u.name borrower_name FROM borrowings b JOIN equipment e ON b.equipment_id=e.equipment_id JOIN users u ON b.borrower_id=u.user_id WHERE b.borrower_id=? OR e.owner_id=? ORDER BY b.request_date DESC,b.borrowing_id DESC");
$stmt->bind_param("ii",$_SESSION["user_id"],$_SESSION["user_id"]);$stmt->execute();$requests=$stmt->get_result();
require "header.php";
?>
<section class="section">
<h1>Borrowing Requests</h1><p>Requests you submitted or requests for equipment you own.</p>
<div class="table-wrap"><table><caption>Borrowing request records</caption><thead><tr><th>Equipment</th><th>Borrower</th><th>Request Date</th><th>Return Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if($requests->num_rows===0): ?><tr><td colspan="6">No borrowing requests found.</td></tr><?php endif; ?>
<?php while($r=$requests->fetch_assoc()): $isOwner=(int)$r["owner_id"]===(int)$_SESSION["user_id"]; ?>
<tr><td><?= e($r["equipment_name"]) ?></td><td><?= e($r["borrower_name"]) ?></td><td><?= e($r["request_date"]) ?></td><td><?= e($r["expected_return_date"]) ?></td><td><span class="status"><?= e($r["status"]) ?></span></td><td>
<?php if($isOwner && $r["status"]==="Pending"): ?>
<a class="small-btn" href="request_action.php?id=<?= $r["borrowing_id"] ?>&action=approve">Approve</a>
<a class="small-btn danger" href="request_action.php?id=<?= $r["borrowing_id"] ?>&action=reject">Reject</a>
<?php elseif(!$isOwner && $r["status"]==="Approved"): ?>
<a class="small-btn" href="request_action.php?id=<?= $r["borrowing_id"] ?>&action=borrow">Mark Borrowed</a>
<?php elseif(!$isOwner && $r["status"]==="Borrowed"): ?>
<a class="small-btn" href="request_action.php?id=<?= $r["borrowing_id"] ?>&action=return">Mark Returned</a>
<?php else: ?><span class="muted">No action</span><?php endif; ?>
</td></tr>
<?php endwhile; ?></tbody></table></div>
</section>
<?php require "footer.php"; ?>