<?php
require 'baglan.php';
giris_zorunlu();

$id = (int)($_GET['id'] ?? 0);
$ilan = ['baslik' => '', 'fiyat' => '', 'oda' => '1+1', 'mesafe_m' => '', 'esyali' => 0, 'resim' => null];
if ($id) {
    $s = $db->prepare('SELECT * FROM ilanlar WHERE id = ?');
    $s->execute([$id]);
    $ilan = $s->fetch() ?: exit('İlan bulunamadı.');
}
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $ilan['baslik']   = trim($_POST['baslik'] ?? '');
    $ilan['fiyat']    = (int)($_POST['fiyat'] ?? 0);
    $ilan['oda']      = $_POST['oda'] ?? '';
    $ilan['mesafe_m'] = (int)($_POST['mesafe_m'] ?? -1);
    $ilan['esyali']   = isset($_POST['esyali']) ? 1 : 0;

    if ($ilan['baslik'] === '' || $ilan['fiyat'] <= 0 || $ilan['mesafe_m'] < 0 || !in_array($ilan['oda'], ODALAR, true))
        $hata = 'Tüm alanları doğru doldurun.';

    // Fotoğraf: tür ve boyut kontrolü, rastgele dosya adı
    $eski = $ilan['resim'];
    $f = $_FILES['resim'] ?? null;
    if (!$hata && $f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $turler = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $bilgi = $f['error'] === UPLOAD_ERR_OK ? getimagesize($f['tmp_name']) : false;
        $uzanti = $bilgi ? ($turler[$bilgi['mime']] ?? null) : null;
        if (!$uzanti || $f['size'] > 2 * 1024 * 1024) {
            $hata = 'En fazla 2 MB JPG, PNG veya WEBP yükleyin.';
        } else {
            $ad = bin2hex(random_bytes(8)) . ".$uzanti";
            if (move_uploaded_file($f['tmp_name'], "uploads/$ad")) $ilan['resim'] = $ad;
            else $hata = 'Fotoğraf kaydedilemedi.';
        }
    }

    if (!$hata) {
        $veri = [$ilan['baslik'], $ilan['fiyat'], $ilan['oda'], $ilan['mesafe_m'], $ilan['esyali'], $ilan['resim']];
        if ($id) {
            $veri[] = $id;
            $sql = 'UPDATE ilanlar SET baslik=?, fiyat=?, oda=?, mesafe_m=?, esyali=?, resim=? WHERE id=?';
        } else {
            $sql = 'INSERT INTO ilanlar (baslik, fiyat, oda, mesafe_m, esyali, resim) VALUES (?,?,?,?,?,?)';
        }
        $db->prepare($sql)->execute($veri);
        if ($eski && $eski !== $ilan['resim'] && is_file("uploads/$eski")) unlink("uploads/$eski");
        git('panel.php');
    }
}
ust($id ? 'İlanı düzenle' : 'Yeni ilan');
?>
<h1><?= $id ? 'İlanı düzenle' : 'Yeni ilan' ?></h1>
<p class="hata"><?= e($hata) ?></p>
<form method="post" enctype="multipart/form-data" class="dikey">
  <input type="hidden" name="token" value="<?= token() ?>">
  <label>Başlık <input name="baslik" maxlength="120" required value="<?= e($ilan['baslik']) ?>"></label>
  <label>Kira (TL) <input type="number" name="fiyat" min="1" required value="<?= e($ilan['fiyat']) ?>"></label>
  <label>Oda <select name="oda">
    <?php foreach (ODALAR as $o): ?><option <?= $o === $ilan['oda'] ? 'selected' : '' ?>><?= $o ?></option><?php endforeach ?>
  </select></label>
  <label>Kampüse mesafe (m) <input type="number" name="mesafe_m" min="0" required value="<?= e($ilan['mesafe_m']) ?>"></label>
  <label class="kutu"><input type="checkbox" name="esyali" <?= $ilan['esyali'] ? 'checked' : '' ?>> Eşyalı</label>
  <label>Fotoğraf <input type="file" name="resim" accept="image/jpeg,image/png,image/webp"></label>
  <button>Kaydet</button>
</form>
<?php alt();
