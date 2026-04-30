<?php
adminKontrol();

$kullanicilar = $db->GetirKullanicilar();
?>

<?php mesajGoster(); ?>

<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-users-cog me-1"></i>Kullanici Listesi
    </h3>
  </div>
  <div class="card-body p-0">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th width="50">#</th>
          <th>Ad Soyad</th>
          <th>Kullanici Adi</th>
          <th>E-posta</th>
          <th class="text-center">Rol</th>
          <th>Kayit Tarihi</th>
          <th class="text-center" width="120">Islemler</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($kullanicilar)): ?>
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Kayitli kullanici bulunamadi.</td>
        </tr>
        <?php else: ?>
        <?php foreach ($kullanicilar as $k): ?>
        <tr>
          <td><?= $k->kullanici_id ?></td>
          <td>
            <i class="fas fa-user-circle me-1 text-muted"></i>
            <strong><?= goster($k->ad_soyad) ?></strong>
          </td>
          <td>@<?= goster($k->kullanici_adi) ?></td>
          <td class="text-muted"><?= goster($k->email ?? '-') ?></td>
          <td class="text-center">
            <?php if ($k->rutbe == 1): ?>
              <span class="badge bg-primary"><i class="fas fa-shield-alt me-1"></i>Admin</span>
            <?php else: ?>
              <span class="badge bg-secondary"><i class="fas fa-user me-1"></i>Kullanici</span>
            <?php endif; ?>
          </td>
          <td><small class="text-muted"><?= tarihFormat($k->tarih) ?></small></td>
          <td class="text-center">
            <?php if ($k->kullanici_id != $db->user->kullanici_id): ?>
            <a href="login.php?do=kullaniciduzenle&id=<?= $k->kullanici_id ?>"
               class="btn btn-warning btn-sm" title="Duzenle">
              <i class="fas fa-edit"></i>
            </a>
            <a href="login.php?do=kullanicisil&id=<?= $k->kullanici_id ?>"
               class="btn btn-danger btn-sm ms-1"
               title="Sil"
               onclick="return confirm('Bu kullaniciy? silmek istiyor musunuz?')">
              <i class="fas fa-trash"></i>
            </a>
            <?php else: ?>
            <span class="badge bg-light text-dark border" title="Kendinizi silemezsiniz">
              <i class="fas fa-lock text-muted"></i>
            </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer text-muted small">
    Toplam <?= count($kullanicilar) ?> kullanici kayitli.
    <small class="ms-2 text-info"><i class="fas fa-info-circle"></i> Kendi hesabinizi silemezsiniz.</small>
  </div>
</div>

