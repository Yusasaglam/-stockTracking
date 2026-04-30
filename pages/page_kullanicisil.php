<?php
adminKontrol();

$kullanici_id = intval($_GET['id'] ?? 0);

if ($kullanici_id <= 0) {
    mesajAyarla('Gecersiz kullanici!', 'danger');
    go('login.php?do=kullanicilar');
}

// Kendini silmeye calisma
if ($kullanici_id == $db->user->kullanici_id) {
    mesajAyarla('Kendi hesabinizi silemezsiniz!', 'danger');
    go('login.php?do=kullanicilar');
}

$kullanici = $db->getirKullaniciTek($kullanici_id);
if (!$kullanici->kullanici_id) {
    mesajAyarla('Kullanici bulunamadi!', 'danger');
    go('login.php?do=kullanicilar');
}

$db->silKullanici($kullanici_id);
mesajAyarla('Kullanici basariyla silindi.', 'success');
go('login.php?do=kullanicilar');
