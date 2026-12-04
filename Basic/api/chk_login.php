<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed.");
}

session_start();

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    header("Location: ../error.php?type=invalid_login");
    exit;
}

try {
    $pdo = require __DIR__ . "/db.php";
    $statement = $pdo->prepare(
        "SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1"
    );
    $statement->execute(["email" => $email]);
    $user = $statement->fetch();
} catch (RuntimeException $error) {
    error_log("Login database error: " . $error->getMessage());
    header("Location: ../error.php?type=service_error");
    exit;
}

if (!$user || !password_verify($password, $user["password_hash"])) {
    header("Location: ../error.php?type=invalid_login");
    exit;
}

session_regenerate_id(true);
$_SESSION["user_id"] = (int) $user["id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"] = $user["email"];
$_SESSION["login_at"] = date("Y-m-d H:i:s");

header("Location: ../user.php");
exit;
