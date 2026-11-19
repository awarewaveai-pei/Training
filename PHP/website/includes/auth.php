<?php
require_once __DIR__ . '/init.php';
const PRIVACY_VERSION = '2026-11-19';
function consent(int $id): void {
    $q = database()->prepare('INSERT OR REPLACE INTO privacy_consents(user_id, version) VALUES (?, ?)');
    $q->execute([$id, PRIVACY_VERSION]);
}
function app_url(): string {
    $url = rtrim(getenv('WEBSITE_URL') ?: '', '/');
    if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~', $url)) throw new RuntimeException('WEBSITE_URL is missing');
    return $url;
}
function google_request(string $url, ?array $fields = null, ?string $token = null): array {
    if (!extension_loaded('curl')) throw new RuntimeException('cURL required');
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>15, CURLOPT_CONNECTTIMEOUT=>5]);
    if ($fields !== null) curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>http_build_query($fields)]);
    if ($token !== null) curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    $body = curl_exec($ch); $status = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    $data = is_string($body) ? json_decode($body, true) : null;
    if ($status !== 200 || !is_array($data)) throw new RuntimeException('Google request failed');
    return $data;
}
