<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $location): void
{
    header('Location: ' . $location, true, 303);
    exit;
}

function flash(string $message): void
{
    $_SESSION['flash_message'] = $message;
}

function get_flash(): ?string
{
    $message = $_SESSION['flash_message'] ?? null;
    unset($_SESSION['flash_message']);

    return is_string($message) ? $message : null;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function require_valid_csrf(): void
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals(csrf_token(), $submittedToken)) {
        http_response_code(400);
        exit('表單已失效，請返回頁面重新操作。');
    }
}

function database(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (!extension_loaded('pdo_sqlite')) {
        throw new RuntimeException('PDO SQLite extension is required.');
    }

    $storageDirectory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'website-data';
    if (!is_dir($storageDirectory) && !mkdir($storageDirectory, 0700, true) && !is_dir($storageDirectory)) {
        throw new RuntimeException('Unable to create the website storage directory.');
    }

    $pdo = new PDO('sqlite:' . $storageDirectory . DIRECTORY_SEPARATOR . 'commerce.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL COLLATE NOCASE UNIQUE,
            password_hash TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_number TEXT NOT NULL UNIQUE,
            user_id INTEGER NOT NULL,
            customer_name TEXT NOT NULL,
            customer_email TEXT NOT NULL,
            phone TEXT NOT NULL,
            shipping_address TEXT NOT NULL,
            payment_method TEXT NOT NULL,
            subtotal INTEGER NOT NULL CHECK (subtotal >= 0),
            shipping_fee INTEGER NOT NULL CHECK (shipping_fee >= 0),
            total INTEGER NOT NULL CHECK (total >= 0),
            status TEXT NOT NULL DEFAULT \'pending\',
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            product_id TEXT NOT NULL,
            product_name TEXT NOT NULL,
            unit_price INTEGER NOT NULL CHECK (unit_price >= 0),
            quantity INTEGER NOT NULL CHECK (quantity > 0),
            subtotal INTEGER NOT NULL CHECK (subtotal >= 0),
            FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
        )'
    );

    $pdo->exec('CREATE TABLE IF NOT EXISTS privacy_consents (user_id INTEGER PRIMARY KEY REFERENCES users(id), version TEXT NOT NULL, accepted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS google_accounts (subject TEXT PRIMARY KEY, user_id INTEGER NOT NULL UNIQUE REFERENCES users(id))');
    $pdo->exec('CREATE TABLE IF NOT EXISTS password_resets (token_hash TEXT PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users(id), expires_at INTEGER NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS auth_throttle (key_hash TEXT PRIMARY KEY, requested_at INTEGER NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS contact_messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        subject TEXT NOT NULL,
        message TEXT NOT NULL,
        privacy_version TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');
    return $pdo;
}

function products(): array
{
    return [
        'lavender' => [
            'id' => 'lavender',
            'name' => '有機薰衣草精油',
            'category' => '薰衣草・花草調',
            'description' => '柔和草本香氣｜10 ml',
            'price' => 880,
            'image' => 'images/organic_lavender_aligned.jpg',
            'alt' => '有機薰衣草精油瓶與新鮮薰衣草',
        ],
        'sweet-orange' => [
            'id' => 'sweet-orange',
            'name' => '有機甜橙精油',
            'category' => '甜橙・柑橘調',
            'description' => '明亮清新香氣｜10 ml',
            'price' => 680,
            'image' => 'images/organic_sweet_orange_aligned.jpg',
            'alt' => '有機甜橙精油瓶、甜橙與橙花',
        ],
        'eucalyptus' => [
            'id' => 'eucalyptus',
            'name' => '有機尤加利精油',
            'category' => '尤加利・清新調',
            'description' => '清新木質香氣｜10 ml',
            'price' => 780,
            'image' => 'images/organic_eucalyptus_aligned.jpg',
            'alt' => '有機尤加利精油瓶與尤加利枝葉',
        ],
    ];
}

function cart_item_count(): int
{
    $cart = $_SESSION['cart'] ?? [];
    if (!is_array($cart)) {
        return 0;
    }

    $catalog = products();
    $count = 0;
    foreach ($cart as $productId => $quantity) {
        if (isset($catalog[$productId]) && is_int($quantity) && $quantity > 0) {
            $count += $quantity;
        }
    }

    return $count;
}

function cart_summary(): array
{
    $cart = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
    $catalog = products();
    $items = [];
    $subtotal = 0;
    $quantityTotal = 0;

    foreach ($cart as $productId => $quantity) {
        if (!isset($catalog[$productId]) || !is_int($quantity) || $quantity < 1 || $quantity > 99) {
            continue;
        }

        $item = $catalog[$productId];
        $item['quantity'] = $quantity;
        $item['subtotal'] = $item['price'] * $quantity;
        $items[] = $item;
        $subtotal += $item['subtotal'];
        $quantityTotal += $quantity;
    }

    return [
        'items' => $items,
        'subtotal' => $subtotal,
        'quantity' => $quantityTotal,
    ];
}

function shipping_fee(): int
{
    return 80;
}

function require_member(): array
{
    $user = $_SESSION['user'] ?? null;
    if (!is_array($user) || !isset($user['id'], $user['name'], $user['email'])) {
        flash('請先登入會員，再查看會員中心。');
        redirect('index.php');
    }

    return $user;
}
