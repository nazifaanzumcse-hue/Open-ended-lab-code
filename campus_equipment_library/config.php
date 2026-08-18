<?php
session_start();

$host = "localhost";
$db = "campus_equipment_library";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function isLoggedIn() { return isset($_SESSION["user_id"]); }

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function flash($type, $message) {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function showFlash() {
    if (isset($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        echo '<div class="alert ' . e($f["type"]) . '">' . e($f["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}
?>