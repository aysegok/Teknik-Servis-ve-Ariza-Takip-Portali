<?php
require 'config.php';
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eposta = al('eposta');
    $sifre = is_string($_POST['sifre'] ?? null) ? $_POST['sifre'] : '';
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL) || strlen($sifre) < 8 || strlen($sifre) > 72) {
        $mesaj = 'Geçerli bir e-posta ve 8-72 karakterlik şifre girin.';
    } elseif (al('islem') === 'kayit') {
        $ad = al('ad');
        if ($ad === '' || mb_strlen($ad) > 100) {
            $mesaj = 'Ad soyad gerekli (en fazla 100 karakter).';
        } elseif (sorgu('SELECT id FROM kullanicilar WHERE eposta = ?', [$eposta])->fetch()) {
            $mesaj = 'Bu e-posta zaten kayıtlı.';
        } else {
            sorgu('INSERT INTO kullanicilar (ad, eposta, sifre) VALUES (?, ?, ?)', [$ad, $eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
            $mesaj = 'Üyelik oluşturuldu. Giriş yapabilirsiniz.';
        }
    } else {
        $k = sorgu('SELECT * FROM kullanicilar WHERE eposta = ?', [$eposta])->fetch();
        if ($k && password_verify($sifre, $k['sifre'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $k['id'];
            $_SESSION['ad'] = $k['ad'];
            $_SESSION['rol'] = $k['rol'];
            git('panel.php');
        }
        $mesaj = 'E-posta veya şifre hatalı.';
    }
}
ust('Giriş / Üye ol');
echo '<p>' . e($mesaj) . '</p>';
foreach (['giris' => 'Giriş yap', 'kayit' => 'Üye ol'] as $islem => $etiket): ?>
<form method="post"><h2><?= $etiket ?></h2><?= csrf() ?><input type="hidden" name="islem" value="<?= $islem ?>">
<?php if ($islem === 'kayit'): ?><label>Ad soyad <input name="ad" maxlength="100" required></label><?php endif ?>
<label>E-posta <input type="email" name="eposta" maxlength="150" required></label>
<label>Şifre <input type="password" name="sifre" minlength="8" maxlength="72" required></label>
<button><?= $etiket ?></button></form>
<?php endforeach;
alt();
