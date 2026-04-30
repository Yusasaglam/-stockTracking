<?php
$kategoriler = $db->GetirKategoriler();
?>

<?php mesajGoster(); ?>

<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-tags me-1"></i>Kategori Listesi</h3>
    <div class="card-tools">
      <a href="login.php?do=kategoriekle" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i>Yeni Kategori
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th width="50">#</th>
          <th>Kategori Adi</th>
          <th>Aciklama</th>
          <th class="text-center" width="100">Urun Sayisi</th>
          <th class="text-center" width="140">Islemler</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($kategoriler)): ?>
        <tr>
          <td colspan="5" class="text-center text-muted py-4">
            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>Kayitli kategori bulunamadi.
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($kategoriler as $k): ?>
        <tr>
          <td><?= $k->kategori_id ?></td>
          <td>
            <i class="fas fa-tag text-primary me-1"></i>
            <strong><?= goster($k->kategori_adi) ?></strong>
          </td>
          <td class="text-muted"><?= goster($k->aciklama ?? '-') ?></td>
          <td class="text-center">
            <span class="badge <?= $k->urun_sayisi > 0 ? 'bg-info' : 'bg-secondary' ?> rounded-pill">
              <?= $k->urun_sayisi ?> urun
            </span>
          </td>
          <td class="text-center">
            <a href="login.php?do=kategoriduzenle&id=<?= $k->kategori_id ?>"
               class="btn btn-warning btn-sm" title="Duzenle">
              <i class="fas fa-edit"></i>
            </a>
            <a href="login.php?do=kategorisil&id=<?= $k->kategori_id ?>"
               class="btn btn-danger btn-sm ms-1"
               title="Sil"
               onclick="return confirm('Bu kategoriyi silmek istiyor musunuz?')">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer text-muted small">
    Toplam <?= count($kategoriler) ?> kategori listelendi.
  </div>
</div>

