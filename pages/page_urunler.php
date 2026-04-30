<?php
$arama       = isset($_GET['arama'])       ? temizle($_GET['arama'])      : '';
$kategori_id = isset($_GET['kategori_id']) ? intval($_GET['kategori_id']) : 0;

$urunler     = $db->urunAraFiltrele($arama, $kategori_id);
$kategoriler = $db->GetirKategoriler();
?>

<?php mesajGoster(); ?>

<!-- Arama ve Filtreleme -->
<div class="card mb-3">
  <div class="card-body py-2">
    <form method="get" action="login.php" class="d-flex flex-wrap align-items-center gap-2">
      <input type="hidden" name="do" value="urunler">
      <div class="input-group" style="width:260px">
        <input type="text" name="arama" class="form-control"
               placeholder="Urun adi veya kodu ara..." value="<?= goster($arama) ?>">
        <button class="btn btn-outline-secondary" type="submit">
          <i class="fas fa-search"></i>
        </button>
      </div>
      <select name="kategori_id" class="form-select" style="width:200px">
        <option value="">Tum Kategoriler</option>
        <?php foreach ($kategoriler as $k): ?>
        <option value="<?= $k->kategori_id ?>"
                <?= ($kategori_id == $k->kategori_id) ? 'selected' : '' ?>>
          <?= goster($k->kategori_adi) ?>
        </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-filter me-1"></i>Filtrele
      </button>
      <?php if ($arama || $kategori_id): ?>
      <a href="login.php?do=urunler" class="btn btn-secondary">
        <i class="fas fa-times me-1"></i>Temizle
      </a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- Urun Listesi -->
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-cubes me-1"></i>Urun Listesi
    </h3>
    <div class="card-tools">
      <a href="login.php?do=urunekle" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i>Yeni Urun
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th width="50">#</th>
          <th>Urun Adi</th>
          <th>Barkod / Kod</th>
          <th>Kategori</th>
          <th class="text-center">Stok</th>
          <th class="text-center">Durum</th>
          <th class="text-end">Alis Fiyati</th>
          <th class="text-end">Satis Fiyati</th>
          <th class="text-center" width="110">Islemler</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($urunler)): ?>
        <tr>
          <td colspan="9" class="text-center text-muted py-4">
            <i class="fas fa-search fa-2x mb-2 d-block"></i>Sonuc bulunamadi.
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($urunler as $u): ?>
        <tr class="<?= ($u->stok_miktari == 0) ? 'table-danger' : (($u->stok_miktari <= $u->kritik_stok) ? 'table-warning' : '') ?>">
          <td><?= $u->urun_id ?></td>
          <td><strong><?= goster($u->urun_adi) ?></strong></td>
          <td><code><?= goster($u->urun_kodu ?? '-') ?></code></td>
          <td>
            <span class="badge bg-info text-dark"><?= goster($u->kategori_adi ?? 'Kategori Yok') ?></span>
          </td>
          <td class="text-center">
            <strong><?= number_format($u->stok_miktari) ?></strong>
            <small class="text-muted d-block">/ <?= $u->kritik_stok ?> kritik</small>
          </td>
          <td class="text-center">
            <?= stokDurumEtiketi($u->stok_miktari, $u->kritik_stok) ?>
          </td>
          <td class="text-end"><?= paraFormat($u->alis_fiyati) ?></td>
          <td class="text-end"><?= paraFormat($u->satis_fiyati) ?></td>
          <td class="text-center">
            <a href="login.php?do=urunduzenle&id=<?= $u->urun_id ?>"
               class="btn btn-warning btn-sm" title="Duzenle">
              <i class="fas fa-edit"></i>
            </a>
            <a href="login.php?do=urunsil&id=<?= $u->urun_id ?>"
               class="btn btn-danger btn-sm ms-1"
               title="Sil"
               onclick="return confirm('Bu urunu silmek istiyor musunuz?')">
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
    Toplam <?= count($urunler) ?> urun listelendi.
  </div>
</div>

