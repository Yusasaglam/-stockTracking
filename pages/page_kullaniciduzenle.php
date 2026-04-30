<?php
adminKontrol();

$hata         = '';
$kullanici_id = intval($_GET['id'] ?? 0);

$kullanici = $db->getirKullaniciTek($kullanici_id);
if (!$kullanici->kullanici_id) {
    mesajAyarla('Kullanici bulunamadi!', 'danger');
    go('login.php?do=kullanicilar');
}

if (isset($_POST['guncelle'])) {
    $entity           = new \Entities\KullaniciEntities();
    $entity->ad_soyad = temizle($_POST['ad_soyad']);
    $entity->email    = temizle($_POST['email']);
    $entity->rutbe    = intval($_POST['rutbe']);

    if (empty($entity->ad_soyad)) {
        $hata = 'Ad Soyad bos birakilamaz!';
    } elseif ($db->guncelleKullanici($entity, $kullanici_id)) {
        mesajAyarla('Kullanici bilgileri guncellendi.', 'success');
        go('login.php?do=kullanicilar');
    } else {
        $hata = 'Guncelleme sirasinda hata olustu!';
    }
}

$f_ad_soyad = isset($_POST['ad_soyad']) ? goster($_POST['ad_soyad']) : goster($kullanici->ad_soyad);
$f_email    = isset($_POST['email'])    ? goster($_POST['email'])    : goster($kullanici->email ?? '');
$f_rutbe    = isset($_POST['rutbe'])    ? intval($_POST['rutbe'])              : intval($kullanici->rutbe);
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card card-warning card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-user-edit me-1"></i>Kullanici Duzenle — #<?= $kullanici_id ?>
        </h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="mb-3">
            <label>Kullanici Adi</label>
            <input type="text" class="form-control"
                   value="@<?= goster($kullanici->kullanici_adi) ?>" disabled>
            <small class="text-muted">Kullanici adi degistirilemez.</small>
          </div>

          <div class="mb-3">
            <label>Ad Soyad <span class="text-danger">*</span></label>
            <input type="text" name="ad_soyad" class="form-control"
                   value="<?= $f_ad_soyad ?>" required>
          </div>

          <div class="mb-3">
            <label>E-posta</label>
            <input type="email" name="email" class="form-control"
                   value="<?= $f_email ?>">
          </div>

          <div class="mb-3">
            <label>Kullanici Rolu <span class="text-danger">*</span></label>
            <select name="rutbe" class="form-select">
              <option value="2" <?= ($f_rutbe == 2) ? 'selected' : '' ?>>Kullanici</option>
              <option value="1" <?= ($f_rutbe == 1) ? 'selected' : '' ?>>Admin</option>
            </select>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="guncelle" class="btn btn-warning">
            <i class="fas fa-save me-1"></i>Guncelle
          </button>
          <a href="login.php?do=kullanicilar" class="btn btn-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i>Geri Don
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

