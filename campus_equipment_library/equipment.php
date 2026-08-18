<?php
require_once "config.php";
$pageTitle="Equipment";
$search=trim($_GET["search"] ?? "");

if ($search !== "") {
$like="%".$search."%";
$stmt=$conn->prepare("SELECT e.*,c.category_name,u.name owner_name FROM equipment e JOIN categories c ON e.category_id=c.category_id JOIN users u ON e.owner_id=u.user_id WHERE e.availability='Available' AND (e.equipment_name LIKE ? OR e.description LIKE ? OR c.category_name LIKE ?) ORDER BY e.created_at DESC");
$stmt->bind_param("sss",$like,$like,$like);
} else {
$stmt=$conn->prepare("SELECT e.*,c.category_name,u.name owner_name FROM equipment e JOIN categories c ON e.category_id=c.category_id JOIN users u ON e.owner_id=u.user_id WHERE e.availability='Available' ORDER BY e.created_at DESC");
}
$stmt->execute(); $equipment=$stmt->get_result();
require "header.php";
?>
<section class="section">
<h1>Available Equipment</h1>
<p>Browse items shared by students and staff.</p>
<form class="search-form" method="get">
<label for="search">Search equipment</label>
<input type="search" id="search" name="search" value="<?= e($search) ?>" placeholder="Search by name, description or category">
<button class="btn" type="submit">Search</button>
<?php if ($search!==""): ?><a class="btn btn-light" href="equipment.php">Clear</a><?php endif; ?>
</form>
<div class="equipment-grid">
<?php if ($equipment->num_rows===0): ?><div class="empty-state"><p>No available equipment was found.</p></div><?php endif; ?>
<?php while($item=$equipment->fetch_assoc()): ?>
<article class="equipment-card">
<?php if($item["image"]): ?><img src="uploads/<?= e($item["image"]) ?>" alt="<?= e($item["equipment_name"]) ?>"><?php else: ?><div class="image-placeholder" aria-hidden="true">No image</div><?php endif; ?>
<div class="card-body">
<h2><?= e($item["equipment_name"]) ?></h2>
<p><strong>Category:</strong> <?= e($item["category_name"]) ?></p>
<p><strong>Condition:</strong> <?= e($item["condition"]) ?></p>
<p><strong>Owner:</strong> <?= e($item["owner_name"]) ?></p>
<p class="status available"><?= e($item["availability"]) ?></p>
<a class="btn" href="equipment_view.php?id=<?= $item["equipment_id"] ?>">View Details</a>
</div></article>
<?php endwhile; ?>
</div>
</section>
<?php require "footer.php"; ?>