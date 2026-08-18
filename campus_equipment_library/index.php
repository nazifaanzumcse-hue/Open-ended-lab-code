<?php
$pageTitle = "Home";
require "header.php";
?>
<section class="hero">
<h1>Campus Equipment Library</h1>
<p>Share academic tools and equipment with other members of the university community.</p>
<div class="hero-actions">
<a class="btn" href="equipment.php">Browse Equipment</a>
<?php if (!isLoggedIn()): ?><a class="btn btn-secondary" href="register.php">Create Account</a><?php endif; ?>
</div>
</section>
<section class="section">
<h2>How the system works</h2>
<div class="steps">
<div class="card"><h3>1. Register or Login</h3><p>Create an account or sign in.</p></div>
<div class="card"><h3>2. Browse Equipment</h3><p>Find an available item you need.</p></div>
<div class="card"><h3>3. Send a Request</h3><p>Submit a borrowing request to the owner.</p></div>
<div class="card"><h3>4. Borrow and Return</h3><p>Use the item and return it when finished.</p></div>
</div>
</section>
<?php require "footer.php"; ?>