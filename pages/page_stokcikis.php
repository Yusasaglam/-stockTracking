<?php
$hata    = '';
$urunler = $db->GetirUrunler();

if (isset($_POST['stok_cikis'])) {
    $urun_id  = intval($_POST['urun_id']);
    $miktar   = intval($_POST['miktar']);
    $aciklama = temizle($_POST['aciklama']);

    if ($urun_id <= 0) {
        $hata = 'Lutfen bir urun seciniz!';
    } elseif ($miktar <= 0) {
        $hata = 'Miktar 0\'dan buyuk olmalidir!';
    } else {
        $sonuc = $db->StokCikisYap($urun_id, $miktar, $aciklama);

        if ($sonuc === false) {
            $urun = $db->getirUrunTek($urun_id);
            $hata = '<strong>Yetersiz stok!</strong> '
                  . goster($urun->urun_adi)
                  . ' urununun mevcut stoku: <strong>' . $urun->stok_miktari . ' adet</strong>.';
        } else {
            $urun = $db->getirUrunTek($urun_id);
            mesajAyarla(
                goster($urun->urun_adi) . ' urunundan ' . $miktar . ' adet cikis yapildi.',
                'success'
            );
            go('login.php?do=stokhareketleri');
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-danger card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-arrow-circle-up text-danger me-1"></i>Stok Cikis
        </h3>
      </div>
      <form method="post">
        <div class="card-body">

          <?php if ($hata): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $hata ?></div>
          <?php endif; ?>

          <div class="alert alert-warning py-2">
            <i class="fas fa-info-circle me-1"></i>
            <small>Stok miktarindan fazla cikis yapilamazsiniz. Yetersiz stokta islem engellenir.</small>
          </div>

          <div class="mb-3">
            <label>Urun Secin <span class="text-danger">*</span></label>
            <select name="urun_id" class="form-select" required>
              <option value="">-- Urun Seciniz --</option>
              <?php foreach ($urunler as $u): ?>
              <option value="<?= $u->urun_id ?>"
                      <?= (isset($_POST['urun_id']) && $_POST['urun_id'] == $u->urun_id) ? 'selected' : '' ?>
                      <?= ($u->stok_miktari == 0) ? 'style="color:red"' : '' ?>>
                [<?= goster($u->urun_kodu ?? '-') ?>]
                <?= goster($u->urun_adi) ?>
                (Mevcut: <?= $u->stok_miktari ?> adet)
                <?= ($u->stok_miktari == 0) ? '- STOK YOK' : '' ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Cikis Miktari <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="number" name="miktar" class="form-control"
                     min="1" placeholder="Kac adet cikis yapilacak?"
                     value="<?= isset($_POST['miktar']) ? intval($_POST['miktar']) : '' ?>"
                     required>
              <span class="input-group-text">Adet</span>
            </div>
          </div>

          <div class="mb-3">
            <label>Aciklama</label>
            <textarea name="aciklama" class="form-control" rows="3"
                      placeholder="Ornek: Satis, kullanim, fire..."><?= isset($_POST['aciklama']) ? goster($_POST['aciklama']) : '' ?></textarea>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" name="stok_cikis" class="btn btn-danger">
            <i class="fas fa-arrow-circle-up me-1"></i>Stok Cikisi Yap
          </button>
          <a href="login.php?do=stokhareketleri" class="btn btn-secondary ms-2">
            <i class="fas fa-list me-1"></i>Hareketler
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

