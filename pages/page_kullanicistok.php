<?php
adminKontrol();

$secili_uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;

if ($secili_uid > 0) {
    $kullanici = $db->getirKullaniciTek($secili_uid);
    if (!$kullanici->kullanici_id || $kullanici->rutbe == 1) {
        mesajAyarla('Kullanici bulunamadi.', 'danger');
        go('login.php?do=kullanicistok');
    }
    $urunler = $db->GetirUrunlerByUser($secili_uid);
} else {
    $kullanici_listesi = $db->kullaniciBazliOzet();
}
?>

<?php mesajGoster(); ?>

<?php if ($secili_uid > 0): ?>

<!-- Kullanici urun listesi -->
<div class="d-flex align-items-center mb-3">
  <a href="login.php?do=kullanicistok" class="btn btn-secondary btn-sm me-3">
    <i class="fas fa-arrow-left me-1"></i>Geri
  </a>
  <h5 class="mb-0">
    <i class="fas fa-user me-1 text-primary"></i>
    <strong><?= goster($kullanici->ad_soyad) ?></strong>
    <small class="text-muted ms-1">@<?= goster($kullanici->kullanici_adi) ?></small>
  </h5>
  <div class="ms-auto">
    <a href="login.php?do=adminstokgiris&uid=<?= $secili_uid ?>" class="btn btn-sm btn-success me-1">
      <i class="fas fa-arrow-down me-1"></i>Stok Giris
    </a>
    <a href="login.php?do=adminstokcikis&uid=<?= $secili_uid ?>" class="btn btn-sm btn-danger me-1">
      <i class="fas fa-arrow-up me-1"></i>Stok Cikis
    </a>
    <a href="login.php?do=adminkategoriekle&uid=<?= $secili_uid ?>" class="btn btn-sm btn-primary">
      <i class="fas fa-folder-plus me-1"></i>Kategori Ekle
    </a>
  </div>
</div>

<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-cubes me-1"></i>Urun Listesi</h3>
    <div class="card-tools">
      <span class="badge bg-primary"><?= count($urunler) ?> urun</span>
    </div>
  </div>
  <div class="card-body p-0">
    <?php if (empty($urunler)): ?>
      <div class="text-center text-muted py-5">
        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
        Bu kullanicinin henuz urunu yok.
      </div>
    <?php else: ?>
    <table class="table table-hover table-sm mb-0">
      <thead class="table-light">
        <tr>
          <th>Urun</th>
          <th>Kategori</th>
          <th class="text-center">Stok</th>
          <th class="text-center">Durum</th>
          <th class="text-end">Satis Fiyati</th>
          <th class="text-end">Toplam Deger</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($urunler as $u): ?>
        <tr>
          <td>
            <strong><?= goster($u->urun_adi) ?></strong>
            <?php if ($u->urun_kodu): ?>
              <br><small class="text-muted"><?= goster($u->urun_kodu) ?></small>
            <?php endif; ?>
          </td>
          <td><small><?= goster($u->kategori_adi ?? '-') ?></small></td>
          <td class="text-center"><strong><?= number_format($u->stok_miktari) ?></strong></td>
          <td class="text-center"><?= stokDurumEtiketi($u->stok_miktari, $u->kritik_stok) ?></td>
          <td class="text-end"><?= paraFormat($u->satis_fiyati) ?></td>
          <td class="text-end"><?= paraFormat($u->stok_miktari * $u->satis_fiyati) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="2">Toplam</th>
          <th class="text-center"><?= number_format(array_sum(array_column($urunler, 'stok_miktari'))) ?></th>
          <th></th>
          <th></th>
          <th class="text-end">
            <?= paraFormat(array_sum(array_map(fn($u) => $u->stok_miktari * $u->satis_fiyati, $urunler))) ?>
          </th>
        </tr>
      </tfoot>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php else: ?>

<!-- Kullanici listesi -->
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-users me-1"></i>Kullanici Stoklari</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($kullanici_listesi)): ?>
      <div class="text-center text-muted py-5">
        <i class="fas fa-users fa-2x mb-2 d-block"></i>
        Henuz kayitli kullanici yok.
      </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>Kullanici</th>
          <th class="text-center">Urun</th>
          <th class="text-center">Toplam Stok</th>
          <th class="text-end">Stok Degeri</th>
          <th class="text-center">Islem</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kullanici_listesi as $k): ?>
        <tr>
          <td>
            <strong><?= goster($k->ad_soyad) ?></strong><br>
            <small class="text-muted">@<?= goster($k->kullanici_adi) ?></small>
          </td>
          <td class="text-center"><span class="badge bg-info text-dark"><?= $k->urun_sayisi ?></span></td>
          <td class="text-center"><strong><?= number_format($k->toplam_stok) ?></strong></td>
          <td class="text-end"><strong><?= paraFormat($k->toplam_deger) ?></strong></td>
          <td class="text-center">
            <a href="login.php?do=kullanicistok&uid=<?= $k->kullanici_id ?>"
               class="btn btn-sm btn-primary">
              <i class="fas fa-eye me-1"></i>Stoka Bak
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php endif; ?>

