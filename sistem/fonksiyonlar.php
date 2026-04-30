<?php
function temizle($veri)
{
    $veri = trim($veri);
    $veri = stripslashes($veri);
    $veri = htmlspecialchars($veri, ENT_QUOTES, 'UTF-8');
    return $veri;
}

function goster($veri, $varsayilan = '-')
{
    if ($veri === null || $veri === '') return $varsayilan;
    return htmlspecialchars(trim($veri), ENT_QUOTES, 'UTF-8');
}

function go($url)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . $url);
    exit;
}

function mesajGoster()
{
    if (!empty($_SESSION['mesaj'])) {
        $tip    = isset($_SESSION['mesaj_tip']) ? $_SESSION['mesaj_tip'] : 'info';
        $mesaj  = $_SESSION['mesaj'];
        unset($_SESSION['mesaj'], $_SESSION['mesaj_tip']);
        echo '<div class="alert alert-' . $tip . ' alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-1"></i>' . $mesaj . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}

function mesajAyarla($mesaj, $tip = 'success')
{
    $_SESSION['mesaj']     = $mesaj;
    $_SESSION['mesaj_tip'] = $tip;
}

function adminKontrol()
{
    global $db;
    if (!$db->isAdmin()) {
        mesajAyarla('Bu sayfaya erisim yetkiniz yok!', 'danger');
        go('login.php?do=anasayfa');
    }
}

function girisKontrol()
{
    global $db;
    if (!$db->checkAccess()) {
        go('login.php');
    }
}

function paraFormat($sayi)
{
    return number_format((float)$sayi, 2, ',', '.') . ' ₺';
}

function tarihFormat($tarih)
{
    if (empty($tarih)) return '-';
    return date('d.m.Y H:i', strtotime($tarih));
}

function stokDurumEtiketi($stok, $kritik)
{
    if ($stok == 0) {
        return '<span class="badge bg-danger">Stok Yok</span>';
    } elseif ($stok <= $kritik) {
        return '<span class="badge bg-warning text-dark">Kritik</span>';
    } else {
        return '<span class="badge bg-success">Normal</span>';
    }
}
