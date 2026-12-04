<?php

if (!extension_loaded("pdo_sqlite")) {
    throw new RuntimeException("PDO SQLite extension is required.");
}

$databasePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "users.sqlite";
$pdo = new PDO("sqlite:" . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec(
    "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL COLLATE NOCASE UNIQUE,
        password_hash TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )"
);

return $pdo;
