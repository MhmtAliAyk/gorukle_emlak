<?php
require 'baglan.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    if (password_verify($_POST['sifre'] ?? '', SIFRE_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        git('panel.php');
    }
    $hata = 'Şifre yanlış, tekrar deneyin.';
}
ust('Ofis girişi');
?>
<h1>Ofis girişi</h1>
<form method="post" class="dikey">
  <input type="hidden" name="token" value="<?= token() ?>">
  <label>Şifre <input type="password" name="sifre" required></label>
  <p class="hata"><?= e($hata) ?></p>
  <button>Giriş yap</button>
</form>
<?php alt();
