<?php
adminKontrol();

$secili_uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;

if (isset($_POST['kategori_adi']) && $secili_uid > 0) {
    $kategori_adi = temizle($_POST['kategori_adi'] ?? '');
    $aciklama     = temizle($_POST['aciklama'] ?? '');

    if (!empty($kategori_adi)) {
        $entity               = new \Entities\KategoriEntities();
        $entity->kategori_adi = $kategori_adi;
        $entity->aciklama     = $aciklama;
        $entity->ekleyen      = $secili_uid;
        $db->ekleKategori($entity);
        mesajAyarla('"' . $kategori_adi . '" kategorisi eklendi.', 'success');
    } else {
        mesajAyarla('Kategori adi bos olamaz.', 'warning');
    }
    go('login.php?do=adminkategoriekle&uid=' . $secili_uid);
}

if ($secili_uid > 0) {
    $kullanici = $db->getirKullaniciTek($secili_uid);
    if (!$kullanici->kullanici_id || $kullanici->rutbe == 1) {
        mesajAyarla('Kullanici bulunamadi.', 'danger');
        go('login.php?do=adminkategoriekle');
    }
    $kategoriler = $db->GetirKategorilerByUser($secili_uid);
} else {
    $kullanici_listesi = $db->kullaniciBazliOzet();
}
?>

<?php mesajGoster(); ?>

<?php if ($secili_uid > 0): ?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-primary card-outline">
      <div class="card-header d-flex align-items-center">
        <a href="login.php?do=adminkategoriekle" class="btn btn-sm btn-secondary me-2">
          <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="card-title mb-0">
          <i class="fas fa-folder-plus me-1"></i>Kategori Ekle —
          <strong><?= goster($kullanici->ad_soyad) ?></strong>
        </h3>
      </div>
      <div class="card-body">
        <form method="post" action="login.php?do=adminkategoriekle&uid=<?= $secili_uid ?>">
          <div class="mb-3">
            <label class="fw-bold">Kategori Adi</label>
            <input type="text" name="kategori_adi" class="form-control"
                   placeholder="Ornek: Elektronik" required>
          </div>
          <div class="mb-3">
            <label class="fw-bold">Aciklama</label>
            <input type="text" name="aciklama" class="form-control" placeholder="Isteğe bagli...">
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-plus me-1"></i>Kategori Ekle
          </button>
        </form>

        <?php if (!empty($kategoriler)): ?>
        <hr>
        <p class="fw-bold text-muted small mb-2">Mevcut Kategoriler</p>
        <div>
          <?php foreach ($kategoriler as $kat): ?>
          <span class="badge bg-light text-dark border me-1 mb-1" style="font-size:0.85rem;padding:6px 10px;">
            <i class="fas fa-tag text-primary me-1"></i><?= goster($kat->kategori_adi) ?>
          </span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php else: ?>

<p class="text-muted mb-3">Kategori eklenecek kullanicıyı secin:</p>
<div class="row">
  <?php if (empty($kullanici_listesi)): ?>
    <div class="col-12 text-center text-muted py-5">Kayitli kullanici yok.</div>
  <?php else: ?>
  <?php foreach ($kullanici_listesi as $k): ?>
  <div class="col-lg-4 col-md-6">
    <div class="card card-outline card-primary">
      <div class="card-body text-center">
        <i class="fas fa-user-circle fa-3x text-primary mb-2"></i>
        <h5 class="mb-0"><?= goster($k->ad_soyad) ?></h5>
        <small class="text-muted">@<?= goster($k->kullanici_adi) ?></small>
        <div class="mt-2 mb-3">
          <span class="badge bg-info text-dark me-1"><?= $k->urun_sayisi ?> urun</span>
          <span class="badge bg-secondary"><?= number_format($k->toplam_stok) ?> adet</span>
        </div>
        <a href="login.php?do=adminkategoriekle&uid=<?= $k->kullanici_id ?>"
           class="btn btn-primary btn-sm w-100">
          <i class="fas fa-folder-plus me-1"></i>Kategori Ekle
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php endif; ?>

