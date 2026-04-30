<?php

namespace Entities;

class KullaniciEntities
{
    public $kullanici_id;
    public $kullanici_adi;
    public $sifre;
    public $ad_soyad;
    public $email;
    public $rutbe;
    public $tarih;
    public $sil;

    const silindi  = 1;
    const silinmedi = 2;
    const admin    = 1;
    const normal   = 2;
}
