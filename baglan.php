<?php
session_start();
// XAMPP varsayılanı: kullanıcı root, şifre boş
$db = new PDO('mysql:host=localhost;dbname=gorukle_emlak;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false, // gerçek prepared statement
]);
const ODALAR = ['1+0', '1+1', '2+1', '3+1'];
const SIFRE_HASH = '$2y$12$u/hXpED2kUO1V.TvnBK85ule7jHF1r4/KWGl2RvCDWQ4OZEYgcm0u'; // yönetici şifresi: gorukle123

// XSS koruması
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// CSRF koruması
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function token_kontrol() {
    if (!hash_equals(token(), (string)($_POST['token'] ?? ''))) exit('Geçersiz istek.');
}
function git($adres) { header("Location: $adres"); exit; }
function giris_zorunlu() { if (empty($_SESSION['admin'])) git('giris.php'); }

function ust($baslik) { ?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($baslik) ?> | Görükle Emlak</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <a class="logo" href="index.php">Görükle Emlak</a>
  <nav>
  <?php if (!empty($_SESSION['admin'])): ?>
    <a href="panel.php">Panel</a> <a href="cikis.php">Çıkış</a>
  <?php else: ?>
    <a href="giris.php">Ofis girişi</a>
  <?php endif ?>
  </nav>
</header>
<main>
<?php }
function alt() { echo '</main><footer>Görükle’de öğrenciye kiralık ev</footer></body></html>'; }
