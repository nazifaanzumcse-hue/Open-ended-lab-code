<?php
require_once "config.php";
$id=(int)($_GET["id"] ?? 0);
$stmt=$conn->prepare("SELECT e.*,c.category_name,u.name owner_name FROM equipment e JOIN categories c ON e.category_id=c.category_id JOIN users u ON e.owner_id=u.user_id WHERE e.equipment_id=?");
$stmt->bind_param("i",$id); $stmt->execute(); $item=$stmt->get_result()->fetch_assoc();
if(!$item){ http_response_code(404); die("Equipment not found."); }
$pageTitle=$item["equipment_name"]; require "header.php";
?>
<section class="detail-card">
<div><?php if($item["image"]): ?><img class="detail-image" src="uploads/<?= e($item["image"]) ?>" alt="<?= e($item["equipment_name"]) ?>"><?php else: ?><div class="image-placeholder large" aria-hidden="true">No image</div><?php endif; ?></div>
<div>
<h1><?= e($item["equipment_name"]) ?></h1>
<p><strong>Category:</strong> <?= e($item["category_name"]) ?></p>
<p><strong>Condition:</strong> <?= e($item["condition"]) ?></p>
<p><strong>Owner:</strong> <?= e($item["owner_name"]) ?></p>
<p><strong>Availability:</strong> <?= e($item["availability"]) ?></p>
<h2>Description</h2><p><?= nl2br(e($item["description"])) ?></p>
<?php if(isLoggedIn() && (int)$item["owner_id"] !== (int)$_SESSION["user_id"] && $item["availability"]==="Available"): ?>
<a class="btn" href="request_borrow.php?id=<?= $item["equipment_id"] ?>">Request to Borrow</a>
<?php elseif(!isLoggedIn() && $item["availability"]==="Available"): ?>
<a class="btn" href="login.php">Login to Request</a>
<?php elseif((int)$item["owner_id"]===(int)($_SESSION["user_id"] ?? 0)): ?>
<p class="note">This is your equipment listing.</p>
<?php else: ?><p class="note">This equipment is currently unavailable.</p><?php endif; ?>
</div>
</section>
<?php require "footer.php"; ?>