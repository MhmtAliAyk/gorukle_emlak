<?php
require 'baglan.php';

// Koşul metinleri sabit; kullanıcı verisi yalnızca ? ile gönderilir
$kosul = ['durum = 1'];
$deger = [];
$filtreler = ['min' => 'fiyat >= ?', 'max' => 'fiyat <= ?', 'mesafe' => 'mesafe_m <= ?'];
foreach ($filtreler as $ad => $sql) {
    $v = filter_var($_GET[$ad] ?? '', FILTER_VALIDATE_INT);
    if ($v !== false) { $kosul[] = $sql; $deger[] = $v; }
}
$oda = $_GET['oda'] ?? '';
if (in_array($oda, ODALAR, true)) { $kosul[] = 'oda = ?'; $deger[] = $oda; }
if (!empty($_GET['esyali'])) $kosul[] = 'esyali = 1';

$sorgu = $db->prepare('SELECT * FROM ilanlar WHERE ' . implode(' AND ', $kosul) . ' ORDER BY id DESC');
$sorgu->execute($deger);
$ilanlar = $sorgu->fetchAll();

ust('Kiralık ilanlar');
?>
<h1>Kampüse yürüme mesafesinde evini bul</h1>
<form class="filtre" method="get">
  <label>En az (TL) <input type="number" name="min" min="0" value="<?= e($_GET['min'] ?? '') ?>"></label>
  <label>En çok (TL) <input type="number" name="max" min="0" value="<?= e($_GET['max'] ?? '') ?>"></label>
  <label>Oda <select name="oda"><option value="">Hepsi</option>
    <?php foreach (ODALAR as $o): ?><option <?= $o === $oda ? 'selected' : '' ?>><?= $o ?></option><?php endforeach ?>
  </select></label>
  <label>Kampüse en çok (m) <input type="number" name="mesafe" min="0" step="100" value="<?= e($_GET['mesafe'] ?? '') ?>"></label>
  <label class="kutu"><input type="checkbox" name="esyali" value="1" <?= !empty($_GET['esyali']) ? 'checked' : '' ?>> Eşyalı</label>
  <button>Filtrele</button>
  <a href="index.php">Temizle</a>
</form>

<p><?= count($ilanlar) ?> ilan bulundu.</p>
<?php if (!$ilanlar): ?><p>Fiyat veya mesafe sınırını genişletip tekrar deneyin.</p><?php endif ?>
<div class="liste">
<?php foreach ($ilanlar as $i): ?>
  <article>
    <?php if ($i['resim']): ?>
      <img src="uploads/<?= e($i['resim']) ?>" alt="<?= e($i['baslik']) ?>">
    <?php else: ?><div class="bos">Fotoğraf yok</div><?php endif ?>
    <div class="bilgi">
      <strong><?= number_format($i['fiyat'], 0, ',', '.') ?> TL</strong>
      <h2><?= e($i['baslik']) ?></h2>
      <p><?= e($i['oda']) ?>, <?= $i['esyali'] ? 'eşyalı' : 'eşyasız' ?></p>
      <div class="yol"><span>Ev</span><i></i><span>Kampüs <?= (int)$i['mesafe_m'] ?> m</span></div>
    </div>
  </article>
<?php endforeach ?>
</div>
<?php alt();
