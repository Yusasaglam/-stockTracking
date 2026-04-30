<?php
adminKontrol();

$secili_uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;

if (isset($_POST['urun_id']) && $secili_uid > 0) {
    $urun_id  = (int)($_POST['urun_id'] ?? 0);
    $miktar   = (int)($_POST['miktar']  ?? 0);
    $aciklama = temizle($_POST['aciklama'] ?? '');

    if ($urun_id > 0 && $miktar > 0) {
        if ($db->AdminStokCikisYap($urun_id, $miktar, $aciklama, $secili_uid)) {
            mesajAyarla('Stok cikisi basariyla kaydedildi.', 'success');
        } else {
            mesajAyarla('Yetersiz stok! Cikis yapilamadi.', 'danger');
        }
    } else {
        mesajAyarla('Urun ve miktar zorunludur.', 'warning');
    }
    go('login.php?do=adminstokcikis&uid=' . $secili_uid);
}

if ($secili_uid > 0) {
    $kullanici = $db->getirKullaniciTek($secili_uid);
    if (!$kullanici->kullanici_id || $kullanici->rutbe == 1) {
        mesajAyarla('Kullanici bulunamadi.', 'danger');
        go('login.php?do=adminstokcikis');
    }
    $urunler = $db->GetirUrunlerByUser($secili_uid);
} else {
    $kullanici_listesi = $db->kullaniciBazliOzet();
}
?>

<?php mesajGoster(); ?>

<?php if ($secili_uid > 0): ?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-danger card-outline">
      <div class="card-header d-flex align-items-center">
        <a href="login.php?do=adminstokcikis" class="btn btn-sm btn-secondary me-2">
          <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="card-title mb-0">
          <i class="fas fa-arrow-circle-up me-1"></i>Stok Cikis —
          <strong><?= goster($kullanici->ad_soyad) ?></strong>
        </h3>
      </div>
      <div class="card-body">
        <?php if (empty($urunler)): ?>
          <div class="text-center text-muted py-4">
            <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
            Bu kullanicinin henuz urunu yok.
          </div>
        <?php else: ?>
        <form method="post" action="login.php?do=adminstokcikis&uid=<?= $secili_uid ?>">
          <div class="mb-3">
            <label class="fw-bold">Urun</label>
            <select name="urun_id" class="form-select" required>
              <?php foreach ($urunler as $u): ?>
              <option value="<?= $u->urun_id ?>">
                <?= goster($u->urun_adi) ?> — Mevcut: <?= $u->stok_miktari ?> adet
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="fw-bold">Miktar</label>
            <input type="number" name="miktar" class="form-control" min="1" placeholder="0" required>
          </div>
          <div class="mb-3">
            <label class="fw-bold">Aciklama</label>
            <input type="text" name="aciklama" class="form-control" placeholder="Isteğe bagli...">
          </div>
          <button type="submit" class="btn btn-danger w-100">
            <i class="fas fa-arrow-up me-1"></i>Cikis Yap
          </button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php else: ?>

<p class="text-muted mb-3">Stok cikisi yapilacak kullanicıyı secin:</p>
<div class="row">
  <?php if (empty($kullanici_listesi)): ?>
    <div class="col-12 text-center text-muted py-5">Kayitli kullanici yok.</div>
  <?php else: ?>
  <?php foreach ($kullanici_listesi as $k): ?>
  <div class="col-lg-4 col-md-6">
    <div class="card card-outline card-danger">
      <div class="card-body text-center">
        <i class="fas fa-user-circle fa-3x text-danger mb-2"></i>
        <h5 class="mb-0"><?= goster($k->ad_soyad) ?></h5>
        <small class="text-muted">@<?= goster($k->kullanici_adi) ?></small>
        <div class="mt-2 mb-3">
          <span class="badge bg-info text-dark me-1"><?= $k->urun_sayisi ?> urun</span>
          <span class="badge bg-secondary"><?= number_format($k->toplam_stok) ?> adet</span>
        </div>
        <a href="login.php?do=adminstokcikis&uid=<?= $k->kullanici_id ?>"
           class="btn btn-danger btn-sm w-100">
          <i class="fas fa-arrow-up me-1"></i>Stok Cikis Yap
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php endif; ?>

