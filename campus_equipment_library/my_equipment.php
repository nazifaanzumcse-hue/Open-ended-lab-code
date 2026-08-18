<?php
require_once "config.php";
requireLogin(); $pageTitle="My Equipment";
$stmt=$conn->prepare("SELECT e.*,c.category_name FROM equipment e JOIN categories c ON e.category_id=c.category_id WHERE e.owner_id=? ORDER BY e.created_at DESC");
$stmt->bind_param("i",$_SESSION["user_id"]);$stmt->execute();$items=$stmt->get_result();
require "header.php";
?>
<section class="section">
<div class="section-heading"><div><h1>My Equipment</h1><p>Equipment listed by you.</p></div><a class="btn" href="add_equipment.php">Add Equipment</a></div>
<div class="equipment-grid">
<?php if($items->num_rows===0): ?><div class="empty-state"><p>You have not listed any equipment yet.</p></div><?php endif; ?>
<?php while($item=$items->fetch_assoc()): ?>
<article class="equipment-card">
<?php if($item["image"]): ?><img src="uploads/<?= e($item["image"]) ?>" alt="<?= e($item["equipment_name"]) ?>"><?php else: ?><div class="image-placeholder" aria-hidden="true">No image</div><?php endif; ?>
<div class="card-body"><h2><?= e($item["equipment_name"]) ?></h2><p><?= e($item["category_name"]) ?></p><p class="status"><?= e($item["availability"]) ?></p><a class="btn btn-secondary" href="equipment_view.php?id=<?= $item["equipment_id"] ?>">View</a></div>
</article>
<?php endwhile; ?>
</div></section>
<?php require "footer.php"; ?>