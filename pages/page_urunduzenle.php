<?php
$hata        = '';
$urun_id     = intval($_GET['id'] ?? 0);
$kategoriler = $db->GetirKategoriler();

$urun = $db->getirUrunTek($urun_id);
if (!$urun->urun_id) {
    mesajAyarla('Urun bulunamadi!', 'danger');
    go('login.php?do=urunler');
}

if (isset($_POST['guncelle'])) {
    $entity               = new \Entities\UrunEntities();
    $entity->kategori_id  = intval($_POST['kategori_id']);
    $entity->urun_adi     = temizle($_POST['urun_adi']);
    $entity->urun_kodu    = temizle($_POST['urun_kodu']);
    $entity->stok_miktari = intval($_POST['stok_miktari']);
    $entity->kritik_stok  = intval($_POST['kritik_stok']);
    $entity->alis_fiyati  = floatval(str_replace(',', '.', $_POST['alis_fiyati']));
    $entity->satis_fiyati = floatval(str_replace(',', '.', $_POST['satis_fiyati']));

    if (empty($entity->urun_adi)) {
        $hata = 'Urun adi bos birakilamaz!';
    } elseif ($db->guncelleUrun($entity, $urun_id)) {
        mesajAyarla('Urun basariyla guncellendi.', 'success');
        go('login.php?do=urunler');
    } else {
        $hata = 'Guncelleme sirasinda bir hata olustu!';
    }
}

$f = [
    'urun_adi'     => isset($_POST['urun_adi'])     ? goster($_POST['urun_adi'])     : goster($urun->urun_adi),
    'urun_kodu'    => isset($_POST['urun_kodu'])    ? goster($_POST['urun_kodu'])    : goster($urun->urun_kodu ?? ''),
    'kategori_id'  => isset($_POST['kategori_id'])  ? intval($_POST['kategori_id'])            : intval($urun->kategori_id),
    'stok_miktari' => isset($_POST['stok_miktari']) ? intval($_POST['stok_miktari'])           : intval($urun->stok_miktari),
    'kritik_stok'  => isset($_POST['kritik_stok'])  ? intval($_POST['kritik_stok'])            : intval($urun->kritik_stok),
    'alis_fiyati'  => isset($_POST['alis_fiyati'])  ? goster($_POST['alis_fiyati'])  : $urun->alis_fiyati,
    'satis_fiyati' => isset($_POST['satis_fiyati']) ? goster($_POST['satis_fiyati']) : $urun->satis_fiyati,
];
?>

<div class="row justify-content-center">
  <div class="col-md-9">
    <div class="card card-warning card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-edit me-1"></i>Urun Duzenle — #<?= $urun_id ?>
        </h3>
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
                       value="<?= $f['urun_adi'] ?>" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label>Barkod / Urun Kodu</label>
                <input type="text" name="urun_kodu" class="form-control"
                       value="<?= $f['urun_kodu'] ?>">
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
                          <?= ($f['kategori_id'] == $k->kategori_id) ? 'selected' : '' ?>>
                    <?= goster($k->kategori_adi) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label>Stok Miktari</label>
                <input type="number" name="stok_miktari" class="form-control"
                       min="0" value="<?= $f['stok_miktari'] ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label>Kritik Stok Esigi</label>
                <input type="number" name="kritik_stok" class="form-control"
                       min="0" value="<?= $f['kritik_stok'] ?>">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label>Alis Fiyati (TL)</label>
                <div class="input-group">
                  <input type="number" name="alis_fiyati" class="form-control"
                         step="0.01" min="0" value="<?= $f['alis_fiyati'] ?>">
                  <span class="input-group-text">&#8378;</span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label>Satis Fiyati (TL)</label>
                <div class="input-group">
                  <input type="number" name="satis_fiyati" class="form-control"
                         step="0.01" min="0" value="<?= $f['satis_fiyati'] ?>">
                  <span class="input-group-text">&#8378;</span>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="guncelle" class="btn btn-warning">
            <i class="fas fa-save me-1"></i>Guncelle
          </button>
          <a href="login.php?do=urunler" class="btn btn-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i>Geri Don
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

