<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

if (
    $name === ""
    || strlen($name) > 100
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 254
    || strlen($password) < 8
    || $password !== $confirmPassword
) {
    header("Location: ../error.php?type=invalid_registration");
    exit;
}

try {
    $pdo = require __DIR__ . "/db.php";
    $statement = $pdo->prepare(
        "INSERT INTO users (name, email, password_hash)
         VALUES (:name, :email, :password_hash)"
    );
    $statement->execute([
        "name" => $name,
        "email" => $email,
        "password_hash" => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (PDOException $error) {
    if ($error->getCode() === "23000") {
        header("Location: ../error.php?type=email_exists");
        exit;
    }

    error_log("Registration database error: " . $error->getMessage());
    header("Location: ../error.php?type=service_error");
    exit;
} catch (RuntimeException $error) {
    error_log("Registration database error: " . $error->getMessage());
    header("Location: ../error.php?type=service_error");
    exit;
}

header("Location: ../login.php?status=registered");
exit;
