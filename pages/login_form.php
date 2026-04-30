<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $app_name ?> - Giris</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

  <div class="card shadow" style="width:400px">

    <div class="card-header bg-primary text-white text-center py-4">
      <i class="fas fa-boxes fa-2x mb-2 d-block"></i>
      <h5 class="mb-0 fw-bold"><?= $app_name ?></h5>
    </div>

    <div class="card-body p-4">

      <?php if ($hata): ?>
        <div class="alert alert-danger py-2">
          <i class="fas fa-exclamation-circle me-1"></i><?= $hata ?>
        </div>
      <?php endif; ?>

      <?php if ($basari): ?>
        <div class="alert alert-success py-2">
          <i class="fas fa-check-circle me-1"></i><?= $basari ?>
        </div>
      <?php endif; ?>

      <ul class="nav nav-tabs mb-3" id="loginTabs">
        <li class="nav-item">
          <a class="nav-link <?= ($aktif_tab == 'giris') ? 'active' : '' ?>"
             data-bs-toggle="tab" href="#giris">Giris Yap</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($aktif_tab == 'kayit') ? 'active' : '' ?>"
             data-bs-toggle="tab" href="#kayit">Kayit Ol</a>
        </li>
      </ul>

      <div class="tab-content">

        <div class="tab-pane fade <?= ($aktif_tab == 'giris') ? 'show active' : '' ?>" id="giris">
          <form method="post" action="login.php">
            <div class="mb-3">
              <label class="form-label">Kullanici Adi</label>
              <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanici adi" required autofocus>
            </div>
            <div class="mb-3">
              <label class="form-label">Sifre</label>
              <input type="password" name="sifre" class="form-control" placeholder="Sifre" required>
            </div>
            <button type="submit" name="giris" class="btn btn-primary w-100">Giris Yap</button>
          </form>
        </div>

        <div class="tab-pane fade <?= ($aktif_tab == 'kayit') ? 'show active' : '' ?>" id="kayit">
          <form method="post" action="login.php">
            <div class="mb-3">
              <label class="form-label">Ad Soyad</label>
              <input type="text" name="k_ad_soyad" class="form-control" placeholder="Ad Soyad" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Kullanici Adi</label>
              <input type="text" name="k_kullanici_adi" class="form-control" placeholder="En az 3 karakter" required>
            </div>
            <div class="mb-3">
              <label class="form-label">E-posta</label>
              <input type="email" name="k_email" class="form-control" placeholder="ornek@mail.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Sifre</label>
              <input type="password" name="k_sifre" class="form-control" placeholder="En az 6 karakter" required>
            </div>
            <button type="submit" name="kayit" class="btn btn-primary w-100">Kayit Ol</button>
          </form>
        </div>

      </div>
    </div>

    <div class="card-footer text-center text-muted small">
      &copy; <?= date('Y') ?> <?= $app_name ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

