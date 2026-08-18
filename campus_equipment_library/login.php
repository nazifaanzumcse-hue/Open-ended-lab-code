<?php
require_once "config.php";
if (isLoggedIn()) { header("Location: dashboard.php"); exit; }

$pageTitle = "Login";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = "Please enter a valid email address.";
elseif ($password === "") $error = "Password is required.";
else {
$stmt = $conn->prepare("SELECT user_id,name,password,role FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if ($user && password_verify($password,$user["password"])) {
session_regenerate_id(true);
$_SESSION["user_id"]=$user["user_id"];
$_SESSION["name"]=$user["name"];
$_SESSION["role"]=$user["role"];
flash("success","Welcome back, ".$user["name"].".");
header("Location: dashboard.php"); exit;
}
$error="Incorrect email or password.";
}
}
require "header.php";
?>
<div class="form-card">
<h1>Login</h1>
<p>Sign in to access your account.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="form-group"><label for="email">Email Address</label><input type="email" id="email" name="email" required></div>
<div class="form-group"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
<button class="btn" type="submit">Login</button>
</form>
</div>
<?php require "footer.php"; ?>