<?php
$hata        = '';
$kategoriler = $db->GetirKategoriler();

if (isset($_POST['kaydet'])) {
    $entity               = new \Entities\UrunEntities();
    $entity->kategori_id  = intval($_POST['kategori_id']);
    $entity->urun_adi     = temizle($_POST['urun_adi']);
    $entity->urun_kodu    = temizle($_POST['urun_kodu']);
    $entity->stok_miktari = intval($_POST['stok_miktari']);
    $entity->kritik_stok  = intval($_POST['kritik_stok']);
    $entity->alis_fiyati  = floatval(str_replace(',', '.', $_POST['alis_fiyati']));
    $entity->satis_fiyati = floatval(str_replace(',', '.', $_POST['satis_fiyati']));
    $entity->ekleyen      = $db->user->kullanici_id;

    if (empty($entity->urun_adi)) {
        $hata = 'Urun adi bos birakilamaz!';
    } elseif ($entity->kategori_id <= 0) {
        $hata = 'Lutfen bir kategori seciniz!';
    } elseif ($db->ekleUrun($entity)) {
        mesajAyarla('Urun basariyla eklendi.', 'success');
        go('login.php?do=urunler');
    } else {
        $hata = 'Urun eklenirken bir hata olustu!';
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-9">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus-square me-1"></i>Yeni Urun Ekle</h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="row">
            <div class="col-md-8">
              <div class="mb-3">
                <label>Urun Adi <span class="text-danger">*</span></label>
                <input type="text" name="urun_adi" class="form-control"
                       placeholder="Urun adini giriniz" required
                       value="<?= isset($_POST['urun_adi']) ? goster($_POST['urun_adi']) : '' ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label>Barkod / Urun Kodu</label>
                <input type="text" name="urun_kodu" class="form-control"
                       placeholder="Ornek: ELK-001"
                       value="<?= isset($_POST['urun_kodu']) ? goster($_POST['urun_kodu']) : '' ?>">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label>Kategori <span class="text-danger">*</span></label>
                <select name="kategori_id" class="form-select" required>
                  <option value="">-- Kategori Seciniz --</option>
                  <?php foreach ($kategoriler as $k): ?>
                  <option value="<?= $k->kategori_id ?>"
                          <?= (isset($_POST['kategori_id']) && $_POST['kategori_id'] == $k->kategori_id) ? 'selected' : '' ?>>
                    <?= goster($k->kategori_adi) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label>Baslangic Stok Miktari</label>
                <input type="number" name="stok_miktari" class="form-control"
                       min="0" value="<?= isset($_POST['stok_miktari']) ? intval($_POST['stok_miktari']) : 0 ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label>Kritik Stok Esigi <span class="text-danger">*</span></label>
                <input type="number" name="kritik_stok" class="form-control"
                       min="0" value="<?= isset($_POST['kritik_stok']) ? intval($_POST['kritik_stok']) : 5 ?>"
                       required>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label>Alis Fiyati (TL)</label>
                <div class="input-group">
                  <input type="number" name="alis_fiyati" class="form-control"
                         step="0.01" min="0"
                         value="<?= isset($_POST['alis_fiyati']) ? goster($_POST['alis_fiyati']) : '0.00' ?>">
                  <span class="input-group-text">&#8378;</span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label>Satis Fiyati (TL)</label>
                <div class="input-group">
                  <input type="number" name="satis_fiyati" class="form-control"
                         step="0.01" min="0"
                         value="<?= isset($_POST['satis_fiyati']) ? goster($_POST['satis_fiyati']) : '0.00' ?>">
                  <span class="input-group-text">&#8378;</span>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="kaydet" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Kaydet
          </button>
          <a href="login.php?do=urunler" class="btn btn-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i>Geri Don
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

