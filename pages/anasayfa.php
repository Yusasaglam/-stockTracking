<?php
$toplam_urun      = $db->toplamUrunSayisi();
$toplam_kategori  = $db->toplamKategoriSayisi();
$toplam_stok      = $db->toplamStokMiktari();
$toplam_deger     = $db->toplamStokDegeri();
$kritik_sayisi    = $db->kritikStokSayisi();
$son_hareketler   = $db->sonStokHareketleri(8);

$is_admin = $db->isAdmin();

if ($is_admin) {
  $kullanici_ozet = $db->kullaniciBazliOzet();
} else {
  $kategori_ozet = $db->kategoriBazliStokOzeti();
}
?>


<div class="row g-3 mb-3">

  <div class="col-lg-3 col-sm-6">
    <div class="stat-card stat-info">
      <div class="stat-body">
        <div>
          <div class="stat-value"><?= $toplam_urun ?></div>
          <div class="stat-label">Toplam Urun</div>
        </div>
        <div class="stat-icon"><i class="fas fa-cubes"></i></div>
      </div>
      <a href="<?= $is_admin ? 'login.php?do=kullanicistok' : 'login.php?do=urunler' ?>" class="stat-footer">
        Detay <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6">
    <div class="stat-card stat-success">
      <div class="stat-body">
        <div>
          <div class="stat-value"><?= $toplam_kategori ?></div>
          <div class="stat-label">Toplam Kategori</div>
        </div>
        <div class="stat-icon"><i class="fas fa-tags"></i></div>
      </div>
      <a href="<?= $is_admin ? 'login.php?do=kullanicistok' : 'login.php?do=kategoriler' ?>" class="stat-footer">
        Detay <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6">
    <div class="stat-card stat-primary">
      <div class="stat-body">
        <div>
          <div class="stat-value"><?= number_format($toplam_stok) ?></div>
          <div class="stat-label">Toplam Stok Adedi</div>
        </div>
        <div class="stat-icon"><i class="fas fa-warehouse"></i></div>
      </div>
      <a href="<?= $is_admin ? 'login.php?do=kullanicistok' : 'login.php?do=stokhareketleri' ?>" class="stat-footer">
        Detay <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6">
    <div class="stat-card <?= $kritik_sayisi > 0 ? 'stat-danger' : 'stat-secondary' ?>">
      <div class="stat-body">
        <div>
          <div class="stat-value"><?= $kritik_sayisi ?></div>
          <div class="stat-label">Kritik Stok Urunu</div>
        </div>
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
      </div>
      <a href="<?= $is_admin ? 'login.php?do=kullanicistok' : 'login.php?do=kritikstok' ?>" class="stat-footer">
        Detay <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>

</div>


<div class="row mb-3">
  <div class="col-12">
    <div class="card border-0" style="background:linear-gradient(135deg,#1565c0,#0d47a1);color:#fff;border-radius:12px;">
      <div class="card-body d-flex align-items-center gap-3 py-3">
        <div style="background:rgba(255,255,255,0.15);border-radius:10px;width:52px;height:52px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fas fa-money-bill-wave fa-lg"></i>
        </div>
        <div>
          <div style="font-size:.85rem;opacity:.8;margin-bottom:2px;">Toplam Stok Degeri (Satis Fiyati Uzerinden)</div>
          <div style="font-size:1.7rem;font-weight:700;line-height:1;"><?= paraFormat($toplam_deger) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">


  <div class="col-lg-7">
    <div class="card card-primary card-outline h-100">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-history me-1"></i>Son Stok Hareketleri
        </h3>
        <?php if (!$is_admin): ?>
          <div class="card-tools">
            <a href="login.php?do=stokhareketleri" class="btn btn-sm btn-primary">
              <i class="fas fa-list me-1"></i>Tumu
            </a>
          </div>
        <?php endif; ?>
      </div>
      <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
          <thead class="table-light">
            <tr>
              <?php if ($is_admin): ?>
                <th>Kullanici</th>
              <?php else: ?>
                <th>Urun</th>
              <?php endif; ?>
              <th>Islem</th>
              <th>Miktar</th>
              <th>Tarih</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($son_hareketler)): ?>
              <tr>
                <td colspan="4" class="text-center text-muted py-3">Hareket bulunamadi</td>
              </tr>
            <?php else: ?>
              <?php foreach ($son_hareketler as $h): ?>
                <tr>
                  <td>
                    <?php if ($is_admin): ?>
                      <strong><?= goster($h->ekleyen_adi ?? 'Bilinmiyor') ?></strong>
                    <?php else: ?>
                      <?= goster($h->urun_adi ?? '-') ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($h->hareket_tipi == 'giris'): ?>
                      <span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i>Giris</span>
                    <?php else: ?>
                      <span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i>Cikis</span>
                    <?php endif; ?>
                  </td>
                  <td><strong><?= $h->miktar ?></strong></td>
                  <td><small class="text-muted"><?= tarihFormat($h->tarih) ?></small></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>


  <div class="col-lg-5">

    <?php if ($is_admin): ?>
      <div class="card card-success card-outline h-100">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-users me-1"></i>Kullanici Bazli Stok
          </h3>
          <div class="card-tools">
            <a href="login.php?do=kullanicistok" class="btn btn-sm btn-success">
              <i class="fas fa-eye me-1"></i>Detay
            </a>
          </div>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Kullanici</th>
                <th class="text-center">Urun</th>
                <th class="text-end">Stok Degeri</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($kullanici_ozet)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted py-3">Kayitli kullanici yok</td>
                </tr>
              <?php else: ?>
                <?php foreach ($kullanici_ozet as $k): ?>
                  <tr>
                    <td>
                      <a href="login.php?do=kullanicistok&uid=<?= $k->kullanici_id ?>">
                        <?= goster($k->ad_soyad) ?>
                      </a>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-info text-dark"><?= $k->urun_sayisi ?></span>
                    </td>
                    <td class="text-end">
                      <strong><?= paraFormat($k->toplam_deger) ?></strong>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    <?php else: ?>
      <div class="card card-success card-outline h-100">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-chart-pie me-1"></i>Kategori Bazli Stok
          </h3>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Kategori</th>
                <th class="text-center">Urun</th>
                <th class="text-end">Stok Degeri</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($kategori_ozet)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted py-3">Veri yok</td>
                </tr>
              <?php else: ?>
                <?php foreach ($kategori_ozet as $k): ?>
                  <tr>
                    <td><?= goster($k->kategori_adi) ?></td>
                    <td class="text-center">
                      <span class="badge bg-info text-dark"><?= $k->urun_sayisi ?></span>
                    </td>
                    <td class="text-end">
                      <strong><?= paraFormat($k->toplam_deger) ?></strong>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>