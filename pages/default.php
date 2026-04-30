<?php
girisKontrol();

$sayfa_dosya = file_exists(__DIR__ . "/page_{$do}.php")
  ? __DIR__ . "/page_{$do}.php"
  : __DIR__ . '/anasayfa.php';

$kritik_stok_sayisi = $db->kritikStokSayisi();
?>
<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= ucfirst($do) ?> | <?= $app_name ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/adminlte4/dist/css/adminlte.min.css">
  <style>
    /* Sidebar */
    .brand-link {
      background: #0d47a1;
    }

    .app-sidebar {
      background: #1a237e !important;
    }

    .sidebar-menu .nav-link.active {
      background-color: #1565c0 !important;
    }

    /* ===== Dashboard Stat Kartlari ===== */
    .stat-card {
      border-radius: 12px;
      overflow: hidden;
      color: #fff;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .15);
    }

    .stat-body {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 22px 16px;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      line-height: 1;
    }

    .stat-label {
      font-size: .85rem;
      opacity: .85;
      margin-top: 4px;
    }

    .stat-icon {
      font-size: 3rem;
      opacity: .25;
    }

    .stat-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 8px 22px;
      background: rgba(0, 0, 0, .12);
      color: #fff;
      text-decoration: none;
      font-size: .83rem;
      transition: background .2s;
    }

    .stat-footer:hover {
      background: rgba(0, 0, 0, .22);
      color: #fff;
    }

    .stat-info {
      background: linear-gradient(135deg, #17a2b8, #0d8fa3);
    }

    .stat-success {
      background: linear-gradient(135deg, #28a745, #1e7e34);
    }

    .stat-primary {
      background: linear-gradient(135deg, #0d6efd, #0a58ca);
    }

    .stat-danger {
      background: linear-gradient(135deg, #dc3545, #b02a37);
    }

    .stat-secondary {
      background: linear-gradient(135deg, #6c757d, #545b62);
    }

    /* ===== Genel Kartlar ===== */
    .card {
      box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
    }

    /* Kritik stok animasyonu */
    .badge-kritik {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1
      }

      50% {
        opacity: .5
      }
    }
  </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">


    <nav class="app-header navbar navbar-expand bg-body shadow-sm">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="fas fa-bars"></i>
            </a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a href="login.php?do=anasayfa" class="nav-link fw-semibold"><?= $app_name ?></a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto">
          <?php if ($kritik_stok_sayisi > 0): ?>
            <li class="nav-item">
              <a href="login.php?do=kritikstok" class="nav-link">
                <i class="fas fa-exclamation-triangle text-warning"></i>
                <span class="badge bg-danger badge-kritik ms-1"><?= $kritik_stok_sayisi ?></span>
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
              <i class="fas fa-user-circle me-1"></i>
              <?= goster($db->user->ad_soyad) ?>
              <?php if ($db->isAdmin()): ?>
                <span class="badge bg-primary ms-1">Admin</span>
              <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <span class="dropdown-item-text text-muted small">
                @<?= goster($db->user->kullanici_adi) ?>
              </span>
              <div class="dropdown-divider"></div>
              <a href="login.php?cikis=1" class="dropdown-item text-danger">
                <i class="fas fa-sign-out-alt me-1"></i>Cikis Yap
              </a>
            </div>
          </li>
        </ul>
      </div>
    </nav>


    <aside class="app-sidebar shadow" data-bs-theme="dark" style="background:#1a237e">
      <div class="sidebar-brand">
        <a href="login.php?do=anasayfa" class="brand-link" style="background:#0d47a1">
          <i class="fas fa-boxes me-2 text-white"></i>
          <span class="brand-text fw-bold text-white"><?= $app_name ?></span>
        </a>
      </div>

      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

            <li class="nav-item">
              <a href="login.php?do=anasayfa"
                class="nav-link <?= ($do == 'anasayfa') ? 'active' : '' ?>">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <?php if ($db->isAdmin()): ?>
              <li class="nav-header" style="color:rgba(255,255,255,0.5);font-size:11px;">STOK YONETIMI</li>
              <li class="nav-item">
                <a href="login.php?do=kullanicistok"
                  class="nav-link <?= ($do == 'kullanicistok') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-boxes"></i>
                  <p>Kullanici Stoklari</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=adminstokgiris"
                  class="nav-link <?= ($do == 'adminstokgiris') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-arrow-circle-down text-success"></i>
                  <p>Stok Giris</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=adminstokcikis"
                  class="nav-link <?= ($do == 'adminstokcikis') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-arrow-circle-up text-danger"></i>
                  <p>Stok Cikis</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=adminkategoriekle"
                  class="nav-link <?= ($do == 'adminkategoriekle') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-folder-plus"></i>
                  <p>Kategori Ekle</p>
                </a>
              </li>

              <li class="nav-header" style="color:rgba(255,255,255,0.5);font-size:11px;">YONETIM</li>
              <li class="nav-item">
                <a href="login.php?do=kullanicilar"
                  class="nav-link <?= ($do == 'kullanicilar') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>Kullanici Yonetimi</p>
                </a>
              </li>

            <?php else: ?>
              <li class="nav-header" style="color:rgba(255,255,255,0.5);font-size:11px;">URUN ISLEMLERI</li>
              <li class="nav-item">
                <a href="login.php?do=urunler"
                  class="nav-link <?= ($do == 'urunler') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-cubes"></i>
                  <p>Urunler</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=urunekle"
                  class="nav-link <?= ($do == 'urunekle') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-plus-square"></i>
                  <p>Urun Ekle</p>
                </a>
              </li>

              <li class="nav-header" style="color:rgba(255,255,255,0.5);font-size:11px;">KATEGORILER</li>
              <li class="nav-item">
                <a href="login.php?do=kategoriler"
                  class="nav-link <?= ($do == 'kategoriler') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-tags"></i>
                  <p>Kategoriler</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=kategoriekle"
                  class="nav-link <?= ($do == 'kategoriekle') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-folder-plus"></i>
                  <p>Kategori Ekle</p>
                </a>
              </li>

              <li class="nav-header" style="color:rgba(255,255,255,0.5);font-size:11px;">STOK ISLEMLERI</li>
              <li class="nav-item">
                <a href="login.php?do=stokgiris"
                  class="nav-link <?= ($do == 'stokgiris') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-arrow-circle-down text-success"></i>
                  <p>Stok Giris</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=stokcikis"
                  class="nav-link <?= ($do == 'stokcikis') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-arrow-circle-up text-danger"></i>
                  <p>Stok Cikis</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=stokhareketleri"
                  class="nav-link <?= ($do == 'stokhareketleri') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-history"></i>
                  <p>Stok Hareketleri</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="login.php?do=kritikstok"
                  class="nav-link <?= ($do == 'kritikstok') ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-exclamation-triangle text-warning"></i>
                  <p>
                    Kritik Stok
                    <?php if ($kritik_stok_sayisi > 0): ?>
                      <span class="badge bg-warning ms-1"><?= $kritik_stok_sayisi ?></span>
                    <?php endif; ?>
                  </p>
                </a>
              </li>
            <?php endif; ?>

          </ul>
        </nav>
      </div>
    </aside>


    <main class="app-main">
      <div class="app-content-header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-6">
              <h3 class="mb-0"><?= ucfirst($do) ?></h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item">
                  <a href="login.php?do=anasayfa"><i class="fas fa-home"></i> Ana Sayfa</a>
                </li>
                <?php if ($do != 'anasayfa'): ?>
                  <li class="breadcrumb-item active"><?= ucfirst($do) ?></li>
                <?php endif; ?>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">
          <?php include $sayfa_dosya; ?>
        </div>
      </div>
    </main>

    <footer class="app-footer">
      <strong>&copy; <?= date('Y') ?> <?= $app_name ?></strong>
      <div class="float-end d-none d-sm-inline-block">
        <b>Surum</b> <?= $app_ver ?>
      </div>
    </footer>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/adminlte4/dist/js/adminlte.min.js"></script>
</body>

</html>