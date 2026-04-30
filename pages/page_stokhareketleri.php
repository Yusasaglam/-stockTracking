<?php
$filtre_tip  = isset($_GET['tip'])  ? temizle($_GET['tip'])  : '';
$filtre_urun = isset($_GET['urun']) ? temizle($_GET['urun']) : '';

$hareketler = $db->GetirStokHareketleri();

if ($filtre_tip || $filtre_urun) {
    $hareketler = array_filter($hareketler, function($h) use ($filtre_tip, $filtre_urun) {
        $tip_ok  = empty($filtre_tip)  || $h->hareket_tipi == $filtre_tip;
        $urun_ok = empty($filtre_urun) ||
                   stripos($h->urun_adi  ?? '', $filtre_urun) !== false ||
                   stripos($h->urun_kodu ?? '', $filtre_urun) !== false;
        return $tip_ok && $urun_ok;
    });
}
?>

<?php mesajGoster(); ?>

<!-- Filtre -->
<div class="card mb-3">
  <div class="card-body py-2">
    <form method="get" action="login.php" class="d-flex flex-wrap align-items-center gap-2">
      <input type="hidden" name="do" value="stokhareketleri">
      <select name="tip" class="form-select" style="width:160px">
        <option value="">Tum Islemler</option>
        <option value="giris" <?= ($filtre_tip == 'giris') ? 'selected' : '' ?>>Stok Giris</option>
        <option value="cikis" <?= ($filtre_tip == 'cikis') ? 'selected' : '' ?>>Stok Cikis</option>
      </select>
      <input type="text" name="urun" class="form-control" style="width:220px"
             placeholder="Urun adi veya kodu..." value="<?= goster($filtre_urun) ?>">
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-filter me-1"></i>Filtrele
      </button>
      <?php if ($filtre_tip || $filtre_urun): ?>
      <a href="login.php?do=stokhareketleri" class="btn btn-secondary">
        <i class="fas fa-times me-1"></i>Temizle
      </a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- Hareket Listesi -->
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-history me-1"></i>Stok Hareket Gecmisi
    </h3>
    <div class="card-tools">
      <a href="login.php?do=stokgiris" class="btn btn-success btn-sm me-1">
        <i class="fas fa-arrow-down me-1"></i>Stok Giris
      </a>
      <a href="login.php?do=stokcikis" class="btn btn-danger btn-sm">
        <i class="fas fa-arrow-up me-1"></i>Stok Cikis
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th width="50">#</th>
          <th>Urun</th>
          <th>Barkod</th>
          <th class="text-center">Islem Tipi</th>
          <th class="text-center">Miktar</th>
          <th>Aciklama</th>
          <th>Islem Yapan</th>
          <th>Tarih</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($hareketler)): ?>
        <tr>
          <td colspan="8" class="text-center text-muted py-4">
            <i class="fas fa-history fa-2x mb-2 d-block"></i>Stok hareketi bulunamadi.
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($hareketler as $h): ?>
        <tr>
          <td><?= $h->hareket_id ?></td>
          <td><strong><?= goster($h->urun_adi ?? '-') ?></strong></td>
          <td><code><?= goster($h->urun_kodu ?? '-') ?></code></td>
          <td class="text-center">
            <?php if ($h->hareket_tipi == 'giris'): ?>
              <span class="badge bg-success px-2 py-1">
                <i class="fas fa-arrow-down me-1"></i>Giris
              </span>
            <?php else: ?>
              <span class="badge bg-danger px-2 py-1">
                <i class="fas fa-arrow-up me-1"></i>Cikis
              </span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <span class="fw-bold <?= ($h->hareket_tipi == 'giris') ? 'text-success' : 'text-danger' ?>">
              <?= ($h->hareket_tipi == 'giris' ? '+' : '-') . $h->miktar ?>
            </span>
          </td>
          <td class="text-muted"><?= goster($h->aciklama ?? '-') ?></td>
          <td><small><?= goster($h->ekleyen_adi ?? '-') ?></small></td>
          <td><small class="text-muted"><?= tarihFormat($h->tarih) ?></small></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer text-muted small">
    Toplam <?= count($hareketler) ?> hareket listelendi.
  </div>
</div>

