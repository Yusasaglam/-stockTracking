<?php
$hata        = '';
$kategori_id = intval($_GET['id'] ?? 0);

$kategori = $db->getirKategoriTek($kategori_id);
if (!$kategori->kategori_id) {
    mesajAyarla('Kategori bulunamadi!', 'danger');
    go('login.php?do=kategoriler');
}

if (isset($_POST['guncelle'])) {
    $entity               = new \Entities\KategoriEntities();
    $entity->kategori_adi = temizle($_POST['kategori_adi']);
    $entity->aciklama     = temizle($_POST['aciklama']);

    if (empty($entity->kategori_adi)) {
        $hata = 'Kategori adi bos birakilamaz!';
    } elseif ($db->guncelleKategori($entity, $kategori_id)) {
        mesajAyarla('Kategori basariyla guncellendi.', 'success');
        go('login.php?do=kategoriler');
    } else {
        $hata = 'Guncelleme sirasinda bir hata olustu!';
    }
}

$kategori_adi = isset($_POST['kategori_adi']) ? goster($_POST['kategori_adi']) : goster($kategori->kategori_adi);
$aciklama     = isset($_POST['aciklama'])     ? goster($_POST['aciklama'])     : goster($kategori->aciklama ?? '');
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-warning card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-edit me-1"></i>Kategori Duzenle — #<?= $kategori_id ?>
        </h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="mb-3">
            <label>Kategori Adi <span class="text-danger">*</span></label>
            <input type="text" name="kategori_adi" class="form-control"
                   value="<?= $kategori_adi ?>" required>
          </div>

          <div class="mb-3">
            <label>Aciklama</label>
            <textarea name="aciklama" class="form-control" rows="3"><?= $aciklama ?></textarea>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="guncelle" class="btn btn-warning">
            <i class="fas fa-save me-1"></i>Guncelle
          </button>
          <a href="login.php?do=kategoriler" class="btn btn-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i>Geri Don
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

