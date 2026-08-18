<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? "Campus Equipment Library") ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
<div class="container nav-wrap">
<a class="brand" href="index.php">Campus Equipment Library</a>
<nav aria-label="Main navigation">
<a href="index.php">Home</a>
<a href="equipment.php">Equipment</a>
<?php if (isLoggedIn()): ?>
<a href="add_equipment.php">Add Equipment</a>
<a href="my_equipment.php">My Equipment</a>
<a href="requests.php">Requests</a>
<a href="dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
</nav>
</div>
</header>
<main class="container">
<?php showFlash(); ?>