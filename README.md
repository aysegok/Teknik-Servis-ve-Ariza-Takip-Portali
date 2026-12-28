# Teknik Servis ve Arıza Takip Portalı

Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.

## İçindekiler
- [Özellikler](#özellikler)
- [Kurulum](#kurulum)
- [Veritabanı](#veritabanı)
- [Güvenlik](#güvenlik)
- [Ekran görüntüleri](#ekran-görüntüleri)

## Özellikler
- Cihaz kabul kaydı ve arıza tespit ücreti onayı
- Takip kodu ile durum sorgulama
- Kullanıcı: kendi kayıtlarını ekler, listeler; işleme alınmadan önce düzenler ve siler
- Admin: tüm kayıtları yönetir, durum ve servis notu girer

## Kurulum
1. XAMPP (PHP 8+) kurun, Apache ve MySQL'i başlatın.
2. Klasörü `htdocs/teknik-servis` altına kopyalayın.
3. phpMyAdmin > İçe Aktar ile `veritabani.sql` dosyasını yükleyin.
4. Gerekirse `config.php` içindeki veritabanı bilgilerini değiştirin.
5. `http://localhost/teknik-servis` adresinden üye olun.
6. Admin yapmak için phpMyAdmin'de çalıştırın, sonra çıkıp tekrar girin:
   `UPDATE kullanicilar SET rol='admin' WHERE eposta='sizin@epostaniz.com';`

## Veritabanı
`kullanicilar` (1-N) `cihazlar` (1-N) `hareketler`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafı doğrulama.

## Ekran görüntüleri
Görüntüleri `ekran/` klasörüne bu adlarla ekleyin.

![Durum sorgulama](ekran/sorgu.png)
![Giriş](ekran/giris.png)
![Cihaz kabul](ekran/kabul.png)
![Admin paneli](ekran/panel.png)
