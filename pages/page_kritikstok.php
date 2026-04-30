<?php
$kritik_urunler = $db->GetirKritikStokUrunler();
?>

<div class="row mb-3">
  <div class="col-12">
    <div class="callout callout-danger">
      <h5><i class="fas fa-exclamation-triangle me-1"></i>Kritik Stok Uyarisi</h5>
      <p class="mb-0">
        Asagidaki urunlerin stok miktari, belirlenen kritik stok esiginin altina dusmüstur.
        Lutfen gerekli stok girislerini yapiniz.
      </p>
    </div>
  </div>
</div>

<div class="card card-danger card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-exclamation-triangle me-1"></i>Kritik Stok Altindaki Urunler
    </h3>
    <div class="card-tools">
      <span class="badge bg-danger rounded-pill" style="font-size:0.9rem;padding:6px 12px">
        <?= count($kritik_urunler) ?> Urun
      </span>
    </div>
  </div>
  <div class="card-body p-0">
    <?php if (empty($kritik_urunler)): ?>
    <div class="text-center text-success py-5">
      <i class="fas fa-check-circle fa-3x mb-3"></i>
      <h5>Tebrikler! Kritik stok altinda urun yok.</h5>
    </div>
    <?php else: ?>
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Urun Adi</th>
          <th>Barkod</th>
          <th>Kategori</th>
          <th class="text-center">Mevcut Stok</th>
          <th class="text-center">Kritik Esik</th>
          <th class="text-center">Durum</th>
          <th class="text-center">Islemler</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kritik_urunler as $u): ?>
        <tr class="<?= ($u->stok_miktari == 0) ? 'table-danger' : 'table-warning' ?>">
          <td><?= $u->urun_id ?></td>
          <td><strong><?= goster($u->urun_adi) ?></strong></td>
          <td><code><?= goster($u->urun_kodu ?? '-') ?></code></td>
          <td>
            <span class="badge bg-info text-dark"><?= goster($u->kategori_adi ?? '-') ?></span>
          </td>
          <td class="text-center">
            <span class="fw-bold <?= ($u->stok_miktari == 0) ? 'text-danger' : 'text-warning' ?>"
                  style="font-size:1.1rem">
              <?= $u->stok_miktari ?>
            </span>
            <small class="d-block text-muted">adet</small>
          </td>
          <td class="text-center">
            <?= $u->kritik_stok ?>
            <small class="d-block text-muted">adet</small>
          </td>
          <td class="text-center">
            <?php if ($u->stok_miktari == 0): ?>
              <span class="badge bg-danger px-2 py-1">
                <i class="fas fa-times-circle me-1"></i>Stok Yok
              </span>
            <?php else: ?>
              <span class="badge bg-warning text-dark px-2 py-1">
                <i class="fas fa-exclamation-triangle me-1"></i>Kritik
              </span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <a href="login.php?do=stokgiris" class="btn btn-success btn-sm" title="Stok Giris Yap">
              <i class="fas fa-arrow-down me-1"></i>Stok Giris
            </a>
            <a href="login.php?do=urunduzenle&id=<?= $u->urun_id ?>"
               class="btn btn-warning btn-sm ms-1" title="Duzenle">
              <i class="fas fa-edit"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <div class="card-footer text-muted small">
    Toplam <?= count($kritik_urunler) ?> urun kritik stok altinda.
  </div>
</div>

