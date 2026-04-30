<?php

namespace Classes;

use Entities\KullaniciEntities;
use Entities\KategoriEntities;
use Entities\UrunEntities;
use Entities\StokHareketEntities;

class code
{
    public $db;
    private $dbhost = 'localhost';
    private $dbuser = 'root';
    private $dbpass = '';
    private $dbname = 'stok_takip';

    public KullaniciEntities $user;

    public function __construct()
    {
        $this->user = ($_SESSION['user'] ?? null) instanceof \Entities\KullaniciEntities
            ? $_SESSION['user']
            : new \Entities\KullaniciEntities();
    }
    public function connect2db(): void
    {
        try {
            $this->db = new \PDO(
                "mysql:host=$this->dbhost;dbname=$this->dbname;charset=utf8mb4",
                $this->dbuser,
                $this->dbpass
            );
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $error) {
            die('<div style="padding:20px;background:#f8d7da;color:#721c24;border-radius:5px;">
                 Veritabani baglanti hatasi: ' . $error->getMessage() . '</div>');
        }
    }

    public function checkAccess(): bool
    {
        if (!$this->user->kullanici_id)                       return false;
        if ($this->user->sil != KullaniciEntities::silinmedi)    return false;
        return true;
    }

    public function isAdmin(): bool
    {
        return $this->user->rutbe == KullaniciEntities::admin;
    }

    public function setSession($data): void
    {
        $_SESSION['user'] = $data;
    }

    public function logout(): void
    {
        $this->user = new KullaniciEntities();
        unset($_SESSION['user']);
    }

    public function kullaniciGiris(string $kullanici_adi, string $sifre): KullaniciEntities
    {
        $sth = $this->db->prepare(
            "SELECT * FROM kullanicilar WHERE kullanici_adi=? AND sil=?"
        );
        $sth->execute([$kullanici_adi, KullaniciEntities::silinmedi]);

        if ($sth->rowCount() > 0) {
            $kullanici = $sth->fetchObject(KullaniciEntities::class);
            if (password_verify($sifre, $kullanici->sifre)) {
                return $kullanici;
            }
        }
        return new KullaniciEntities();
    }

    public function kullaniciKayit(KullaniciEntities $entity): int
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM kullanicilar WHERE kullanici_adi=?");
        $sth->execute([$entity->kullanici_adi]);
        if ($sth->fetchColumn() > 0) return 0;

        $sth = $this->db->prepare(
            "INSERT INTO kullanicilar SET
                kullanici_adi = ?,
                sifre         = ?,
                ad_soyad      = ?,
                email         = ?,
                rutbe         = ?,
                sil           = ?"
        );
        $sth->execute([
            $entity->kullanici_adi,
            password_hash($entity->sifre, PASSWORD_DEFAULT),
            $entity->ad_soyad,
            $entity->email,
            KullaniciEntities::normal,
            KullaniciEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function GetirKullanicilar(): array
    {
        $sth = $this->db->prepare(
            "SELECT * FROM kullanicilar WHERE sil=? ORDER BY kullanici_id DESC"
        );
        $sth->execute([KullaniciEntities::silinmedi]);
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function getirKullaniciTek(int $kullanici_id): KullaniciEntities
    {
        $sth = $this->db->prepare(
            "SELECT * FROM kullanicilar WHERE kullanici_id=? AND sil=?"
        );
        $sth->execute([$kullanici_id, KullaniciEntities::silinmedi]);
        return $sth->rowCount() > 0
            ? $sth->fetchObject(KullaniciEntities::class)
            : new KullaniciEntities();
    }

    public function guncelleKullanici(KullaniciEntities $entity, int $kullanici_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE kullanicilar SET ad_soyad=?, email=?, rutbe=? WHERE kullanici_id=?"
        );
        $sth->execute([
            $entity->ad_soyad,
            $entity->email,
            $entity->rutbe,
            $kullanici_id,
        ]);
        return $sth->rowCount();
    }

    public function silKullanici(int $kullanici_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE kullanicilar SET sil=? WHERE kullanici_id=?"
        );
        $sth->execute([KullaniciEntities::silindi, $kullanici_id]);
        return $sth->rowCount();
    }

    public function GetirKategoriler(): array
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT k.*,
                        (SELECT COUNT(*) FROM urunler u
                         WHERE u.kategori_id=k.kategori_id AND u.sil=?) AS urun_sayisi
                 FROM kategoriler k WHERE k.sil=? ORDER BY k.kategori_id DESC"
            );
            $sth->execute([UrunEntities::silinmedi, KategoriEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT k.*,
                        (SELECT COUNT(*) FROM urunler u
                         WHERE u.kategori_id=k.kategori_id AND u.sil=? AND u.ekleyen=?) AS urun_sayisi
                 FROM kategoriler k WHERE k.sil=? AND k.ekleyen=? ORDER BY k.kategori_id DESC"
            );
            $sth->execute([
                UrunEntities::silinmedi,
                $this->user->kullanici_id,
                KategoriEntities::silinmedi,
                $this->user->kullanici_id,
            ]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function getirKategoriTek(int $kategori_id): KategoriEntities
    {
        $sth = $this->db->prepare(
            "SELECT * FROM kategoriler WHERE kategori_id=? AND sil=?"
        );
        $sth->execute([$kategori_id, KategoriEntities::silinmedi]);
        return $sth->rowCount() > 0
            ? $sth->fetchObject(KategoriEntities::class)
            : new KategoriEntities();
    }

    public function ekleKategori(KategoriEntities $entity): int
    {
        $sth = $this->db->prepare(
            "INSERT INTO kategoriler SET
                kategori_adi = ?,
                aciklama     = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $entity->kategori_adi,
            $entity->aciklama,
            $entity->ekleyen,
            KategoriEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function guncelleKategori(KategoriEntities $entity, int $kategori_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE kategoriler SET kategori_adi=?, aciklama=? WHERE kategori_id=?"
        );
        $sth->execute([
            $entity->kategori_adi,
            $entity->aciklama,
            $kategori_id,
        ]);
        return $sth->rowCount();
    }

    public function silKategori(int $kategori_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE kategoriler SET sil=? WHERE kategori_id=?"
        );
        $sth->execute([KategoriEntities::silindi, $kategori_id]);
        return $sth->rowCount();
    }

    public function kategoriUrunSayisi(int $kategori_id): int
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT COUNT(*) FROM urunler WHERE kategori_id=? AND sil=?"
            );
            $sth->execute([$kategori_id, UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT COUNT(*) FROM urunler WHERE kategori_id=? AND sil=? AND ekleyen=?"
            );
            $sth->execute([$kategori_id, UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (int)$sth->fetchColumn();
    }

    public function GetirKategorilerByUser(int $uid): array
    {
        $sth = $this->db->prepare(
            "SELECT * FROM kategoriler WHERE sil=? AND ekleyen=? ORDER BY kategori_id DESC"
        );
        $sth->execute([KategoriEntities::silinmedi, $uid]);
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function GetirUrunler(): array
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT u.*, k.kategori_adi
                 FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
                 WHERE u.sil=? ORDER BY u.urun_id DESC"
            );
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT u.*, k.kategori_adi
                 FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
                 WHERE u.sil=? AND u.ekleyen=? ORDER BY u.urun_id DESC"
            );
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function getirUrunTek(int $urun_id): UrunEntities
    {
        $sth = $this->db->prepare(
            "SELECT u.*, k.kategori_adi
             FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
             WHERE u.urun_id=? AND u.sil=?"
        );
        $sth->execute([$urun_id, UrunEntities::silinmedi]);
        return $sth->rowCount() > 0
            ? $sth->fetchObject(UrunEntities::class)
            : new UrunEntities();
    }

    public function ekleUrun(UrunEntities $entity): int
    {
        $sth = $this->db->prepare(
            "INSERT INTO urunler SET
                kategori_id  = ?,
                urun_adi     = ?,
                urun_kodu    = ?,
                stok_miktari = ?,
                kritik_stok  = ?,
                alis_fiyati  = ?,
                satis_fiyati = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $entity->kategori_id,
            $entity->urun_adi,
            $entity->urun_kodu,
            $entity->stok_miktari,
            $entity->kritik_stok,
            $entity->alis_fiyati,
            $entity->satis_fiyati,
            $entity->ekleyen,
            UrunEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function guncelleUrun(UrunEntities $entity, int $urun_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE urunler SET
                kategori_id  = ?,
                urun_adi     = ?,
                urun_kodu    = ?,
                stok_miktari = ?,
                kritik_stok  = ?,
                alis_fiyati  = ?,
                satis_fiyati = ?
             WHERE urun_id=?"
        );
        $sth->execute([
            $entity->kategori_id,
            $entity->urun_adi,
            $entity->urun_kodu,
            $entity->stok_miktari,
            $entity->kritik_stok,
            $entity->alis_fiyati,
            $entity->satis_fiyati,
            $urun_id,
        ]);
        return $sth->rowCount();
    }

    public function silUrun(int $urun_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE urunler SET sil=? WHERE urun_id=?"
        );
        $sth->execute([UrunEntities::silindi, $urun_id]);
        return $sth->rowCount();
    }

    public function GetirKritikStokUrunler(): array
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT u.*, k.kategori_adi
                 FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
                 WHERE u.sil=? AND u.stok_miktari<=u.kritik_stok ORDER BY u.stok_miktari ASC"
            );
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT u.*, k.kategori_adi
                 FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
                 WHERE u.sil=? AND u.stok_miktari<=u.kritik_stok AND u.ekleyen=?
                 ORDER BY u.stok_miktari ASC"
            );
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function urunAraFiltrele(string $arama, int $kategori_id): array
    {
        $sql    = "SELECT u.*, k.kategori_adi
                   FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
                   WHERE u.sil=?";
        $params = [UrunEntities::silinmedi];

        if (!$this->isAdmin()) {
            $sql     .= " AND u.ekleyen=?";
            $params[] = $this->user->kullanici_id;
        }
        if (!empty($arama)) {
            $sql     .= " AND (u.urun_adi LIKE ? OR u.urun_kodu LIKE ?)";
            $params[] = '%' . $arama . '%';
            $params[] = '%' . $arama . '%';
        }
        if (!empty($kategori_id)) {
            $sql     .= " AND u.kategori_id=?";
            $params[] = $kategori_id;
        }
        $sql .= " ORDER BY u.urun_id DESC";

        $sth = $this->db->prepare($sql);
        $sth->execute($params);
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function GetirUrunlerByUser(int $uid): array
    {
        $sth = $this->db->prepare(
            "SELECT u.*, k.kategori_adi
             FROM urunler u LEFT JOIN kategoriler k ON u.kategori_id=k.kategori_id
             WHERE u.sil=? AND u.ekleyen=? ORDER BY u.urun_id DESC"
        );
        $sth->execute([UrunEntities::silinmedi, $uid]);
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function GetirStokHareketleri(): array
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT sh.*, u.urun_adi, u.urun_kodu, k.ad_soyad AS ekleyen_adi
                 FROM stokhareketleri sh
                 LEFT JOIN urunler u      ON sh.urun_id=u.urun_id
                 LEFT JOIN kullanicilar k ON sh.ekleyen=k.kullanici_id
                 WHERE sh.sil=? ORDER BY sh.hareket_id DESC"
            );
            $sth->execute([StokHareketEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT sh.*, u.urun_adi, u.urun_kodu, k.ad_soyad AS ekleyen_adi
                 FROM stokhareketleri sh
                 LEFT JOIN urunler u      ON sh.urun_id=u.urun_id
                 LEFT JOIN kullanicilar k ON sh.ekleyen=k.kullanici_id
                 WHERE sh.sil=? AND sh.ekleyen=? ORDER BY sh.hareket_id DESC"
            );
            $sth->execute([StokHareketEntities::silinmedi, $this->user->kullanici_id]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function StokGirisYap(int $urun_id, int $miktar, string $aciklama): int
    {
        $sth = $this->db->prepare(
            "UPDATE urunler SET stok_miktari=stok_miktari+? WHERE urun_id=?"
        );
        $sth->execute([$miktar, $urun_id]);

        $sth = $this->db->prepare(
            "INSERT INTO stokhareketleri SET
                urun_id      = ?,
                hareket_tipi = ?,
                miktar       = ?,
                aciklama     = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $urun_id,
            StokHareketEntities::giris,
            $miktar,
            $aciklama,
            $this->user->kullanici_id,
            StokHareketEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function StokCikisYap(int $urun_id, int $miktar, string $aciklama): int|false
    {
        $sth = $this->db->prepare(
            "SELECT stok_miktari FROM urunler WHERE urun_id=? AND sil=?"
        );
        $sth->execute([$urun_id, UrunEntities::silinmedi]);
        $urun = $sth->fetch(\PDO::FETCH_OBJ);

        if (!$urun || $urun->stok_miktari < $miktar) return false;

        $sth = $this->db->prepare(
            "UPDATE urunler SET stok_miktari=stok_miktari-? WHERE urun_id=?"
        );
        $sth->execute([$miktar, $urun_id]);

        $sth = $this->db->prepare(
            "INSERT INTO stokhareketleri SET
                urun_id      = ?,
                hareket_tipi = ?,
                miktar       = ?,
                aciklama     = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $urun_id,
            StokHareketEntities::cikis,
            $miktar,
            $aciklama,
            $this->user->kullanici_id,
            StokHareketEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function AdminStokGirisYap(int $urun_id, int $miktar, string $aciklama, int $ekleyen_id): int
    {
        $sth = $this->db->prepare(
            "UPDATE urunler SET stok_miktari=stok_miktari+? WHERE urun_id=?"
        );
        $sth->execute([$miktar, $urun_id]);

        $sth = $this->db->prepare(
            "INSERT INTO stokhareketleri SET
                urun_id      = ?,
                hareket_tipi = ?,
                miktar       = ?,
                aciklama     = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $urun_id,
            StokHareketEntities::giris,
            $miktar,
            $aciklama,
            $ekleyen_id,
            StokHareketEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function AdminStokCikisYap(int $urun_id, int $miktar, string $aciklama, int $ekleyen_id): int|false
    {
        $sth = $this->db->prepare(
            "SELECT stok_miktari FROM urunler WHERE urun_id=? AND sil=?"
        );
        $sth->execute([$urun_id, UrunEntities::silinmedi]);
        $urun = $sth->fetch(\PDO::FETCH_OBJ);

        if (!$urun || $urun->stok_miktari < $miktar) return false;

        $sth = $this->db->prepare(
            "UPDATE urunler SET stok_miktari=stok_miktari-? WHERE urun_id=?"
        );
        $sth->execute([$miktar, $urun_id]);

        $sth = $this->db->prepare(
            "INSERT INTO stokhareketleri SET
                urun_id      = ?,
                hareket_tipi = ?,
                miktar       = ?,
                aciklama     = ?,
                ekleyen      = ?,
                sil          = ?"
        );
        $sth->execute([
            $urun_id,
            StokHareketEntities::cikis,
            $miktar,
            $aciklama,
            $ekleyen_id,
            StokHareketEntities::silinmedi,
        ]);
        return $sth->rowCount();
    }

    public function toplamUrunSayisi(): int
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM urunler WHERE sil=?");
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM urunler WHERE sil=? AND ekleyen=?");
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (int)$sth->fetchColumn();
    }

    public function toplamKategoriSayisi(): int
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM kategoriler WHERE sil=?");
            $sth->execute([KategoriEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM kategoriler WHERE sil=? AND ekleyen=?");
            $sth->execute([KategoriEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (int)$sth->fetchColumn();
    }

    public function toplamStokMiktari(): int
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare("SELECT COALESCE(SUM(stok_miktari),0) FROM urunler WHERE sil=?");
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare("SELECT COALESCE(SUM(stok_miktari),0) FROM urunler WHERE sil=? AND ekleyen=?");
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (int)$sth->fetchColumn();
    }

    public function toplamStokDegeri(): float
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare("SELECT COALESCE(SUM(stok_miktari*satis_fiyati),0) FROM urunler WHERE sil=?");
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare("SELECT COALESCE(SUM(stok_miktari*satis_fiyati),0) FROM urunler WHERE sil=? AND ekleyen=?");
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (float)$sth->fetchColumn();
    }

    public function kritikStokSayisi(): int
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM urunler WHERE sil=? AND stok_miktari<=kritik_stok");
            $sth->execute([UrunEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare("SELECT COUNT(*) FROM urunler WHERE sil=? AND stok_miktari<=kritik_stok AND ekleyen=?");
            $sth->execute([UrunEntities::silinmedi, $this->user->kullanici_id]);
        }
        return (int)$sth->fetchColumn();
    }

    public function sonStokHareketleri(int $limit = 10): array
    {
        $limit = (int)$limit;
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT sh.*, u.urun_adi, k.ad_soyad AS ekleyen_adi
                 FROM stokhareketleri sh
                 LEFT JOIN urunler u      ON sh.urun_id=u.urun_id
                 LEFT JOIN kullanicilar k ON sh.ekleyen=k.kullanici_id
                 WHERE sh.sil=? ORDER BY sh.hareket_id DESC LIMIT $limit"
            );
            $sth->execute([StokHareketEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT sh.*, u.urun_adi, k.ad_soyad AS ekleyen_adi
                 FROM stokhareketleri sh
                 LEFT JOIN urunler u      ON sh.urun_id=u.urun_id
                 LEFT JOIN kullanicilar k ON sh.ekleyen=k.kullanici_id
                 WHERE sh.sil=? AND sh.ekleyen=? ORDER BY sh.hareket_id DESC LIMIT $limit"
            );
            $sth->execute([StokHareketEntities::silinmedi, $this->user->kullanici_id]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function kullaniciBazliOzet(): array
    {
        $sth = $this->db->prepare(
            "SELECT k.kullanici_id, k.kullanici_adi, k.ad_soyad,
                    COUNT(DISTINCT u.urun_id)                         AS urun_sayisi,
                    COALESCE(SUM(u.stok_miktari), 0)                  AS toplam_stok,
                    COALESCE(SUM(u.stok_miktari*u.satis_fiyati), 0)   AS toplam_deger
             FROM kullanicilar k
             LEFT JOIN urunler u ON k.kullanici_id=u.ekleyen AND u.sil=?
             WHERE k.sil=? AND k.rutbe=?
             GROUP BY k.kullanici_id, k.kullanici_adi, k.ad_soyad
             ORDER BY toplam_stok DESC"
        );
        $sth->execute([UrunEntities::silinmedi, KullaniciEntities::silinmedi, KullaniciEntities::normal]);
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }

    public function kategoriBazliStokOzeti(): array
    {
        if ($this->isAdmin()) {
            $sth = $this->db->prepare(
                "SELECT k.kategori_adi,
                        COUNT(u.urun_id)                                AS urun_sayisi,
                        COALESCE(SUM(u.stok_miktari), 0)               AS toplam_stok,
                        COALESCE(SUM(u.stok_miktari*u.satis_fiyati),0) AS toplam_deger
                 FROM kategoriler k
                 LEFT JOIN urunler u ON k.kategori_id=u.kategori_id AND u.sil=?
                 WHERE k.sil=? GROUP BY k.kategori_id, k.kategori_adi ORDER BY toplam_deger DESC"
            );
            $sth->execute([UrunEntities::silinmedi, KategoriEntities::silinmedi]);
        } else {
            $sth = $this->db->prepare(
                "SELECT k.kategori_adi,
                        COUNT(u.urun_id)                                AS urun_sayisi,
                        COALESCE(SUM(u.stok_miktari), 0)               AS toplam_stok,
                        COALESCE(SUM(u.stok_miktari*u.satis_fiyati),0) AS toplam_deger
                 FROM kategoriler k
                 LEFT JOIN urunler u ON k.kategori_id=u.kategori_id AND u.sil=? AND u.ekleyen=?
                 WHERE k.sil=? AND k.ekleyen=?
                 GROUP BY k.kategori_id, k.kategori_adi ORDER BY toplam_deger DESC"
            );
            $sth->execute([
                UrunEntities::silinmedi,
                $this->user->kullanici_id,
                KategoriEntities::silinmedi,
                $this->user->kullanici_id,
            ]);
        }
        return $sth->rowCount() > 0 ? $sth->fetchAll(\PDO::FETCH_CLASS) : [];
    }
}
