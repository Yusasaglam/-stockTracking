<?php
$kategori_id = intval($_GET['id'] ?? 0);

if ($kategori_id <= 0) {
    mesajAyarla('Gecersiz kategori!', 'danger');
    go('login.php?do=kategoriler');
}

// Kategoriye ait urun var mi kontrol
$urun_sayisi = $db->kategoriUrunSayisi($kategori_id);

if ($urun_sayisi > 0) {
    mesajAyarla(
        'Bu kategoride ' . $urun_sayisi . ' aktif urun bulunmaktadir. Silmeden once urunleri baska kategoriye tasiniz veya siliniz!',
        'danger'
    );
} else {
    $kategori = $db->getirKategoriTek($kategori_id);
    if ($kategori->kategori_id) {
        $db->silKategori($kategori_id);
        mesajAyarla('Kategori basariyla silindi.', 'success');
    } else {
        mesajAyarla('Kategori bulunamadi!', 'danger');
    }
}

go('login.php?do=kategoriler');
