<?php
require_once "config.php";
requireLogin();
$pageTitle = "Dashboard";

$stmt=$conn->prepare("SELECT COUNT(*) total FROM equipment WHERE owner_id=?");
$stmt->bind_param("i",$_SESSION["user_id"]); $stmt->execute();
$myEquipment=$stmt->get_result()->fetch_assoc()["total"];

$stmt=$conn->prepare("SELECT COUNT(*) total FROM borrowings WHERE borrower_id=?");
$stmt->bind_param("i",$_SESSION["user_id"]); $stmt->execute();
$myRequests=$stmt->get_result()->fetch_assoc()["total"];

$stmt=$conn->prepare("SELECT COUNT(*) total FROM borrowings b JOIN equipment e ON b.equipment_id=e.equipment_id WHERE e.owner_id=?");
$stmt->bind_param("i",$_SESSION["user_id"]); $stmt->execute();
$ownerRequests=$stmt->get_result()->fetch_assoc()["total"];

require "header.php";
?>
<section class="section">
<h1>Dashboard</h1><p>Welcome, <?= e($_SESSION["name"]) ?>.</p>
<div class="stats">
<div class="stat-card"><strong><?= $myEquipment ?></strong><span>My Equipment</span></div>
<div class="stat-card"><strong><?= $myRequests ?></strong><span>My Borrowing Requests</span></div>
<div class="stat-card"><strong><?= $ownerRequests ?></strong><span>Requests for My Equipment</span></div>
</div>
<div class="dashboard-links">
<a class="btn" href="add_equipment.php">Add Equipment</a>
<a class="btn btn-secondary" href="equipment.php">Browse Equipment</a>
<a class="btn btn-secondary" href="requests.php">View Requests</a>
</div>
</section>
<?php require "footer.php"; ?>