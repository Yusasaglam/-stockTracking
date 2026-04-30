<?php

namespace Entities;

class StokHareketEntities
{
    public $hareket_id;
    public $urun_id;
    public $hareket_tipi;
    public $miktar;
    public $aciklama;
    public $ekleyen;
    public $sil;

    const silindi  = 1;
    const silinmedi = 2;
    const giris    = 'giris';
    const cikis    = 'cikis';
}
