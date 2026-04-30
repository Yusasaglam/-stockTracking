<?php

require_once 'sistem/config.php';
require_once 'sistem/fonksiyonlar.php';
require_once 'sistem/loader.php';

if (isset($_GET['cikis'])) {
    $db->logout();
    go('login.php');
}

if (!$db->checkAccess()) {

    $hata      = '';
    $basari    = '';
    $aktif_tab = 'giris';

    if (isset($_POST['giris'])) {
        $kullanici_adi = temizle($_POST['kullanici_adi']);
        $sifre         = $_POST['sifre'];

        $kullanici = $db->kullaniciGiris($kullanici_adi, $sifre);

        if ($kullanici->kullanici_id) {
            $db->setSession($kullanici);
            go('login.php?do=anasayfa');
        } else {
            $hata = 'Kullanici adi veya sifre hatali!';
        }
    }

    if (isset($_POST['kayit'])) {
        $aktif_tab = 'kayit';

        $entity                = new \Entities\KullaniciEntities();
        $entity->kullanici_adi = temizle($_POST['k_kullanici_adi']);
        $entity->sifre         = $_POST['k_sifre'];
        $entity->ad_soyad      = temizle($_POST['k_ad_soyad']);
        $entity->email         = temizle($_POST['k_email']);

        if (strlen($entity->kullanici_adi) < 3) {
            $hata = 'Kullanici adi en az 3 karakter olmalidir!';
        } elseif (strlen($entity->sifre) < 6) {
            $hata = 'Sifre en az 6 karakter olmalidir!';
        } elseif ($db->kullaniciKayit($entity)) {
            $basari    = 'Kayit basarili! Giris yapabilirsiniz.';
            $aktif_tab = 'giris';
        } else {
            $hata = 'Bu kullanici adi zaten kullaniliyor!';
        }
    }

    include 'pages/login_form.php';
    exit;
}

$do = $_GET['do'] ?? 'anasayfa';
$do = temizle($do);

include 'pages/default.php';
