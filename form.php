<?php
require 'config.php';
giris_gerekli();
$id = (int)($_GET['id'] ?? 0);
$c = ['cihaz' => '', 'ariza' => '', 'durum' => DURUMLAR[0]];
if ($id) {
    $c = sorgu('SELECT * FROM cihazlar WHERE id = ?', [$id])->fetch();
    if (!$c || (!admin() && ($c['kullanici_id'] != $_SESSION['id'] || $c['durum'] !== DURUMLAR[0]))) {
        http_response_code(403);
        exit('Bu kayda erişemezsiniz.');
    }
}
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cihaz = al('cihaz');
    $ariza = al('ariza');
    $durum = admin() && in_array(al('durum'), DURUMLAR, true) ? al('durum') : $c['durum'];
    $not = admin() ? mb_substr(al('not'), 0, 255) : '';
    if ($cihaz === '' || mb_strlen($cihaz) > 100 || $ariza === '' || mb_strlen($ariza) > 1000) {
        $hata = 'Cihaz (en fazla 100) ve arıza (en fazla 1000 karakter) alanlarını doldurun.';
    } elseif (!$id && al('onay') !== '1') {
        $hata = 'Arıza tespit ücretini onaylamanız gerekiyor.';
    } else {
        $db->beginTransaction();
        if ($id) {
            sorgu('UPDATE cihazlar SET cihaz = ?, ariza = ?, durum = ? WHERE id = ?', [$cihaz, $ariza, $durum, $id]);
        } else {
            $kod = 'TS-' . strtoupper(bin2hex(random_bytes(4)));
            sorgu('INSERT INTO cihazlar (kullanici_id, takip_kodu, cihaz, ariza, ucret) VALUES (?, ?, ?, ?, ?)', [$_SESSION['id'], $kod, $cihaz, $ariza, UCRET]);
        }
        if (!$id || $durum !== $c['durum'] || $not !== '') {
            sorgu('INSERT INTO hareketler (cihaz_id, durum, aciklama) VALUES (?, ?, ?)', [$id ?: $db->lastInsertId(), $durum, $not ?: ($id ? 'Durum güncellendi' : 'Ücret onaylandı, cihaz kaydı açıldı')]);
        }
        $db->commit();
        git('panel.php');
    }
    $c['cihaz'] = $cihaz;
    $c['ariza'] = $ariza;
}
ust($id ? 'Kaydı düzenle' : 'Cihaz kabul kaydı');
?>
<p><?= e($hata) ?></p>
<form method="post"><?= csrf() ?>
<label>Cihaz (marka, model) <input name="cihaz" value="<?= e($c['cihaz']) ?>" maxlength="100" required></label>
<label>Arıza açıklaması <textarea name="ariza" maxlength="1000" required><?= e($c['ariza']) ?></textarea></label>
<?php if (!$id): ?><label><input type="checkbox" name="onay" value="1" required> <?= UCRET ?> TL arıza tespit ücretini onaylıyorum.</label><?php endif ?>
<?php if ($id && admin()): ?>
<label>Durum <select name="durum"><?php foreach (DURUMLAR as $d) echo '<option' . ($d === $c['durum'] ? ' selected' : '') . '>' . e($d) . '</option>'; ?></select></label>
<label>Servis notu <input name="not" maxlength="255"></label>
<?php endif ?>
<button>Kaydet</button></form>
<?php alt();
