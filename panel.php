<?php
require 'config.php';
giris_gerekli();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Admin her kaydı, kullanıcı yalnızca işleme alınmamış kendi kaydını silebilir
    if (admin()) sorgu('DELETE FROM cihazlar WHERE id = ?', [(int)al('sil')]);
    else sorgu('DELETE FROM cihazlar WHERE id = ? AND kullanici_id = ? AND durum = ?', [(int)al('sil'), $_SESSION['id'], DURUMLAR[0]]);
    git('panel.php');
}
$ara = is_string($_GET['ara'] ?? null) ? trim($_GET['ara']) : '';
$durum = $_GET['durum'] ?? '';
$sql = 'SELECT c.*, k.ad FROM cihazlar c JOIN kullanicilar k ON k.id = c.kullanici_id WHERE (c.cihaz LIKE ? OR c.takip_kodu LIKE ?)';
$p = ["%$ara%", "%$ara%"];
if (in_array($durum, DURUMLAR, true)) { $sql .= ' AND c.durum = ?'; $p[] = $durum; }
if (!admin()) { $sql .= ' AND c.kullanici_id = ?'; $p[] = $_SESSION['id']; }
ust('Kayıtlar');
?>
<form><label>Cihaz veya kod <input name="ara" value="<?= e($ara) ?>"></label>
<label>Durum <select name="durum"><option value="">Tümü</option><?php foreach (DURUMLAR as $d) echo '<option' . ($d === $durum ? ' selected' : '') . '>' . e($d) . '</option>'; ?></select></label><button>Filtrele</button></form>
<div class="tablo"><table><tr><th>Kod</th><th>Müşteri</th><th>Cihaz</th><th>Durum</th><th>Ücret</th><th>İşlem</th></tr>
<?php foreach (sorgu("$sql ORDER BY c.id DESC", $p) as $c): ?>
<tr><td><a href="index.php?kod=<?= e($c['takip_kodu']) ?>"><?= e($c['takip_kodu']) ?></a></td><td><?= e($c['ad']) ?></td><td><?= e($c['cihaz']) ?></td><td><?= e($c['durum']) ?></td><td><?= e($c['ucret']) ?> TL</td><td>
<?php if (admin() || $c['durum'] === DURUMLAR[0]): ?>
<a href="form.php?id=<?= (int)$c['id'] ?>">Düzenle</a>
<form method="post" onsubmit="return confirm('Kayıt silinsin mi?')"><?= csrf() ?><button name="sil" value="<?= (int)$c['id'] ?>">Sil</button></form>
<?php endif ?></td></tr>
<?php endforeach ?></table></div>
<?php alt();
