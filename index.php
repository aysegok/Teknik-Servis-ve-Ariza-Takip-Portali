<?php
require 'config.php';
ust('Teknik Servis ve Arıza Takip Portalı');
$kod = is_string($_GET['kod'] ?? null) ? strtoupper(trim($_GET['kod'])) : '';
?>
<p>Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.</p>
<form><label>Takip kodu <input name="kod" value="<?= e($kod) ?>" maxlength="11" required></label><button>Sorgula</button></form>
<?php
if ($kod !== '') {
    $c = sorgu('SELECT * FROM cihazlar WHERE takip_kodu = ?', [$kod])->fetch();
    if (!$c) {
        echo '<p>Bu kodla kayıt bulunamadı.</p>';
    } else {
        echo '<h2>' . e($c['cihaz']) . ': ' . e($c['durum']) . '</h2><ul>';
        foreach (sorgu('SELECT * FROM hareketler WHERE cihaz_id = ? ORDER BY id', [$c['id']]) as $h) {
            echo '<li>' . e($h['tarih']) . ' | ' . e($h['durum']) . ' | ' . e($h['aciklama']) . '</li>';
        }
        echo '</ul>';
    }
}
alt();
