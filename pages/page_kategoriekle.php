<?php
$hata   = '';
$basari = '';

if (isset($_POST['kaydet'])) {
    $entity               = new \Entities\KategoriEntities();
    $entity->kategori_adi = temizle($_POST['kategori_adi']);
    $entity->aciklama     = temizle($_POST['aciklama']);
    $entity->ekleyen      = $db->user->kullanici_id;

    if (empty($entity->kategori_adi)) {
        $hata = 'Kategori adi bos birakilamaz!';
    } elseif ($db->ekleKategori($entity)) {
        mesajAyarla('Kategori basariyla eklendi.', 'success');
        go('login.php?do=kategoriler');
    } else {
        $hata = 'Kategori eklenirken bir hata olustu!';
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-folder-plus me-1"></i>Yeni Kategori Ekle</h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="mb-3">
            <label>Kategori Adi <span class="text-danger">*</span></label>
            <input type="text" name="kategori_adi" class="form-control"
                   placeholder="Kategori adini giriniz" required
                   value="<?= isset($_POST['kategori_adi']) ? goster($_POST['kategori_adi']) : '' ?>">
          </div>

          <div class="mb-3">
            <label>Aciklama</label>
            <textarea name="aciklama" class="form-control" rows="3"
                      placeholder="Kategori aciklamasi (isteğe bagli)"><?= isset($_POST['aciklama']) ? goster($_POST['aciklama']) : '' ?></textarea>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="kaydet" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Kaydet
          </button>
          <a href="login.php?do=kategoriler" class="btn btn-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i>Geri Don
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

