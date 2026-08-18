<?php
require_once "config.php";
if (isLoggedIn()) { header("Location: dashboard.php"); exit; }

$pageTitle = "Register";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$student_staff_id = trim($_POST["student_staff_id"] ?? "");
$contact = trim($_POST["contact"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";
$role = $_POST["role"] ?? "Student";

if ($name === "") $errors[] = "Name is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
if ($student_staff_id === "") $errors[] = "University ID is required.";
if ($contact === "") $errors[] = "Contact information is required.";
if (strlen($password) < 8) $errors[] = "Password must contain at least 8 characters.";
if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
if (!in_array($role, ["Student","Staff"], true)) $errors[] = "Please select a valid user type.";

if (!$errors) {
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? OR student_staff_id = ?");
$stmt->bind_param("ss", $email, $student_staff_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
$errors[] = "An account with this email or university ID already exists.";
} else {
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name,email,student_staff_id,contact,password,role) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("ssssss", $name,$email,$student_staff_id,$contact,$hash,$role);
if ($stmt->execute()) {
flash("success","Registration successful. You can now log in.");
header("Location: login.php"); exit;
}
$errors[] = "Registration could not be completed.";
}
}
}
require "header.php";
?>
<div class="form-card">
<h1>Create Account</h1>
<p>Register to list or borrow campus equipment.</p>
<?php if ($errors): ?><div class="alert error"><?php foreach ($errors as $x): ?><p><?= e($x) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="form-group"><label for="name">Full Name</label><input type="text" id="name" name="name" required></div>
<div class="form-group"><label for="email">Email Address</label><input type="email" id="email" name="email" required></div>
<div class="form-group"><label for="student_staff_id">University ID</label><input type="text" id="student_staff_id" name="student_staff_id" required></div>
<div class="form-group"><label for="contact">Contact Number</label><input type="text" id="contact" name="contact" required></div>
<div class="form-group"><label for="password">Password</label><input type="password" id="password" name="password" required><small>Use at least 8 characters.</small></div>
<div class="form-group"><label for="confirm_password">Confirm Password</label><input type="password" id="confirm_password" name="confirm_password" required></div>
<div class="form-group"><label for="role">User Type</label><select id="role" name="role"><option>Student</option><option>Staff</option></select></div>
<button class="btn" type="submit">Register</button>
</form>
</div>
<?php require "footer.php"; ?>