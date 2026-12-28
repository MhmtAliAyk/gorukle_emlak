<?php
require 'baglan.php';
giris_zorunlu();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['islem'] ?? '') === 'durum') {
        // Tek tıkla aktif <-> pasif
        $db->prepare('UPDATE ilanlar SET durum = 1 - durum WHERE id = ?')->execute([$id]);
    } elseif (($_POST['islem'] ?? '') === 'sil') {
        $s = $db->prepare('SELECT resim FROM ilanlar WHERE id = ?');
        $s->execute([$id]);
        $resim = $s->fetchColumn();
        $db->prepare('DELETE FROM ilanlar WHERE id = ?')->execute([$id]);
        if ($resim && is_file("uploads/$resim")) unlink("uploads/$resim");
    }
    git('panel.php');
}
$ilanlar = $db->query('SELECT * FROM ilanlar ORDER BY durum DESC, id DESC')->fetchAll();
ust('Panel');
?>
<h1>İlanlarım</h1>
<p><a class="buton" href="form.php">Yeni ilan ekle</a></p>
<div class="tablo"><table>
<tr><th>İlan</th><th>Fiyat</th><th>Durum</th><th>İşlemler</th></tr>
<?php foreach ($ilanlar as $i): ?>
<tr class="<?= $i['durum'] ? '' : 'pasif' ?>">
  <td><?= e($i['baslik']) ?></td>
  <td><?= (int)$i['fiyat'] ?> TL</td>
  <td><?= $i['durum'] ? 'Aktif' : 'Pasif' ?></td>
  <td>
    <a href="form.php?id=<?= (int)$i['id'] ?>">Düzenle</a>
    <form method="post">
      <input type="hidden" name="token" value="<?= token() ?>">
      <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
      <button name="islem" value="durum"><?= $i['durum'] ? 'Pasif yap' : 'Aktif yap' ?></button>
      <button name="islem" value="sil" class="sil" onclick="return confirm('İlan silinsin mi?')">Sil</button>
    </form>
  </td>
</tr>
<?php endforeach ?>
</table></div>
<?php alt();
