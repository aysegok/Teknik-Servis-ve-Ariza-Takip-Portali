<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
const UCRET = 500;
const DURUMLAR = ['Kabul edildi', 'Arıza tespitinde', 'Onarımda', 'Teslime hazır', 'Teslim edildi'];
$db = new PDO('mysql:host=localhost;dbname=teknik_servis;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function sorgu($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function git($url) { header("Location: $url"); exit; }
function giris_gerekli() { if (empty($_SESSION['id'])) git('giris.php'); }
function admin() { return ($_SESSION['rol'] ?? '') === 'admin'; }
function al($ad) { $v = $_POST[$ad] ?? ''; return is_string($v) ? trim($v) : ''; }
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', al('csrf'))) {
    http_response_code(403);
    exit('Geçersiz istek. Sayfayı yenileyin.');
}
function ust($baslik) {
    echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($baslik) . '</title><link rel="stylesheet" href="style.css"></head><body><nav><a href="index.php">Durum sorgula</a>';
    if (!empty($_SESSION['id'])) {
        echo '<a href="panel.php">Kayıtlar</a><a href="form.php">Yeni kayıt</a><form method="post" action="cikis.php">' . csrf() . '<button>Çıkış (' . e($_SESSION['ad']) . ')</button></form>';
    } else {
        echo '<a href="giris.php">Giriş / Üye ol</a>';
    }
    echo '</nav><main><h1>' . e($baslik) . '</h1>';
}
function alt() { echo '</main></body></html>'; }
