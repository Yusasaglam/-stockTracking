<?php
$hata    = '';
$urunler = $db->GetirUrunler();

if (isset($_POST['stok_giris'])) {
    $urun_id  = intval($_POST['urun_id']);
    $miktar   = intval($_POST['miktar']);
    $aciklama = temizle($_POST['aciklama']);

    if ($urun_id <= 0) {
        $hata = 'Lutfen bir urun seciniz!';
    } elseif ($miktar <= 0) {
        $hata = 'Miktar 0\'dan buyuk olmalidir!';
    } elseif ($db->StokGirisYap($urun_id, $miktar, $aciklama)) {
        $urun = $db->getirUrunTek($urun_id);
        mesajAyarla(
            goster($urun->urun_adi) . ' urunu icin ' . $miktar . ' adet stok girisi yapildi.',
            'success'
        );
        go('login.php?do=stokhareketleri');
    } else {
        $hata = 'Stok girisi sirasinda hata olustu!';
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-success card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-arrow-circle-down text-success me-1"></i>Stok Giris
        </h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="mb-3">
            <label>Urun Secin <span class="text-danger">*</span></label>
            <select name="urun_id" class="form-select" required>
              <option value="">-- Urun Seciniz --</option>
              <?php foreach ($urunler as $u): ?>
              <option value="<?= $u->urun_id ?>"
                      <?= (isset($_POST['urun_id']) && $_POST['urun_id'] == $u->urun_id) ? 'selected' : '' ?>>
                [<?= goster($u->urun_kodu ?? '-') ?>]
                <?= goster($u->urun_adi) ?>
                (Mevcut: <?= $u->stok_miktari ?> adet)
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Giris Miktari <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="number" name="miktar" class="form-control"
                     min="1" placeholder="Kac adet giris yapilacak?"
                     value="<?= isset($_POST['miktar']) ? intval($_POST['miktar']) : '' ?>"
                     required>
              <span class="input-group-text">Adet</span>
            </div>
          </div>

          <div class="mb-3">
            <label>Aciklama</label>
            <textarea name="aciklama" class="form-control" rows="3"
                      placeholder="Ornek: Tedarikci satin alim, Iade urun..."><?= isset($_POST['aciklama']) ? goster($_POST['aciklama']) : '' ?></textarea>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="stok_giris" class="btn btn-success">
            <i class="fas fa-arrow-circle-down me-1"></i>Stok Girisi Yap
          </button>
          <a href="login.php?do=stokhareketleri" class="btn btn-secondary ms-2">
            <i class="fas fa-list me-1"></i>Hareketler
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

