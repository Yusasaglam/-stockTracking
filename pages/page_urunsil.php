<?php
$urun_id = intval($_GET['id'] ?? 0);

if ($urun_id <= 0) {
    mesajAyarla('Gecersiz urun!', 'danger');
    go('login.php?do=urunler');
}

$urun = $db->getirUrunTek($urun_id);
if (!$urun->urun_id) {
    mesajAyarla('Urun bulunamadi!', 'danger');
    go('login.php?do=urunler');
}

$db->silUrun($urun_id);
mesajAyarla('Urun basariyla silindi.', 'success');
go('login.php?do=urunler');
