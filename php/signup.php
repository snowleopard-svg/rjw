<?php
session_start();
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../html/signup.html");
    exit;
}

$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $email === "" || $password === "") {
    die("Please fill out all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

// Check if username or email already exists
$checkSql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
$checkStmt = $conn->prepare($checkSql);

if (!$checkStmt) {
    die("Failed to prepare account check.");
}

$checkStmt->bind_param("ss", $username, $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $checkStmt->close();
    die("An account with that username or email already exists.");
}
$checkStmt->close();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$insertSql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
$insertStmt = $conn->prepare($insertSql);

if (!$insertStmt) {
    die("Failed to prepare account creation.");
}

$insertStmt->bind_param("sss", $username, $email, $passwordHash);

if ($insertStmt->execute()) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $insertStmt->insert_id;
    $_SESSION["username"] = $username;
    $_SESSION["email"] = $email;

    $insertStmt->close();
    header("Location: shell.php");
    exit;
} else {
    $insertStmt->close();
    die("Could not create account.");
}