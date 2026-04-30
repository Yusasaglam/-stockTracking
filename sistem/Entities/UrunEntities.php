<?php

namespace Entities;

class UrunEntities
{
    public $urun_id;
    public $kategori_id;
    public $kategori_adi;
    public $urun_adi;
    public $urun_kodu;
    public $stok_miktari;
    public $kritik_stok;
    public $alis_fiyati;
    public $satis_fiyati;
    public $ekleyen;
    public $sil;

    const silindi  = 1;
    const silinmedi = 2;
}
