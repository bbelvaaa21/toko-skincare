<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

include '../include/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: produk_admin.php");
    exit();
}

$id_product = mysqli_real_escape_string($koneksi, $_GET['id']);

$query_ambil = mysqli_query($koneksi, "SELECT * FROM products WHERE id_product = '$id_product'");
$data = mysqli_fetch_assoc($query_ambil);

if (!$data) {
    header("Location: produk_admin.php");
    exit();
}

if (isset($_POST['konfirmasi_hapus'])) {
    if (!empty($data['gambar'])) {
        $path_gambar = "../img/" . $data['gambar'];
        if (file_exists($path_gambar) && $data['gambar'] !== 'default.png') {
            unlink($path_gambar);
        }
    }

    $hapus = mysqli_query($koneksi, "DELETE FROM products WHERE id_product = '$id_product'");

    if ($hapus) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='produk_admin.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal menghapus produk.'); window.location='produk_admin.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Admin - Konfirmasi Hapus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-utama: #ff80ab;    /* Soft Pink Cerah */
            --pink-sidebar: #f8bbd0;  /* Pastel Sweet Pink */
            --pink-bg: #fff5f7;       /* Soft Pink Muted Background */
            --pink-tua: #c2185b;      /* Dusty Rose untuk Teks & Judul */
        }

        body { 
    font-family: 'Segoe UI', Arial, sans-serif; 
    background-color: #fff1f5; 
    margin: 0; 
    padding: 0; 
    display: flex;
    min-height: 100vh;
}


.sidebar { 
    width: 280px; 
    background-color: #fff1f5; 
    min-height: 100vh; 
    position: fixed;
    left: 0;
    top: 0;
    padding: 30px 20px;
    z-index: 100;
}

.sidebar-logo { 
    font-size: 18px; 
    color: #333; 
    margin-bottom: 25px;
    padding-left: 10px;
    font-weight: 500;
}

.sidebar-menu { 
    display: flex;
    flex-direction: column;
    gap: 15px; 
}

.menu-item { 
    display: block; 
    padding: 15px 25px; 
    background-color: #ffffff; /* Kotak Putih */
    color: #4b0082; /* Warna teks ungu gelap */
    text-decoration: none; 
    font-weight: 600; 
    font-size: 14px; 
    border-radius: 15px; /* Melengkung rounded pill */
    border: 2px solid transparent;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    transition: 0.3s;
}

.menu-item:hover { 
    border-color: #d63384; 
    color: #d63384; 
}


.menu-item.active { 
    border-color: #d63384; 
    color: #d63384; 
    background-color: #ffffff;
}

.menu-logout { 
    color: #4b0082; 
}

.main-content {
    margin-left: 280px;
    padding: 50px 40px;
    flex: 1;
    width: calc(100% - 280px);
}
        

        .card-konfirmasi {
            background-color: white;
            padding: 45px 40px;
            border-radius: 24px;
            border: 1px solid #fce4ec;
            box-shadow: 0 12px 32px rgba(194, 24, 91, 0.05);
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-sizing: border-box;
        }

        .badge-warning {
            background-color: #fff3e0;
            color: #e65100;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .card-konfirmasi h2 {
            color: var(--pink-tua);
            margin: 0 0 10px 0;
            font-size: 24px;
            font-weight: 700;
        }

        .card-konfirmasi p {
            color: #616161;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 30px 0;
        }

        /* --- DETAIL ITEM BOX --- */
        .produk-detail-box {
            background: #fff8f9;
            border: 1px solid #fce4ec;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            text-align: left;
            margin-bottom: 35px;
        }

        .img-preview {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid var(--pink-sidebar);
            background-color: white;
        }

        .info-text .nama {
            font-size: 16px;
            font-weight: 700;
            color: #4a148c;
            margin-bottom: 4px;
            display: block;
        }

        .info-text .harga {
            font-size: 14px;
            font-weight: 600;
            color: var(--pink-tua);
            display: block;
        }


        .btn-bar {
            display: flex;
            gap: 15px;
        }

        .btn-action {
            flex: 1;
            padding: 14px 20px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
        }

        .btn-danger {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .btn-danger:hover {
            background-color: #c62828;
            color: white;
            border-color: #c62828;
            box-shadow: 0 4px 12px rgba(198, 40, 40, 0.2);
        }

        .btn-secondary {
            background-color: #f5f5f5;
            color: #424242;
            border: 1px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
            color: #212121;
        }
    </style>
</head>
<body>

   <div class="sidebar">
        <div class="sidebar-logo">Glow Admin</div>
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="menu-item">Dashboard Utama</a>
            <a href="manajemen_produk.php" class="menu-item active">Manajemen Produk</a>
            <a href="laporan_transaksi.php" class="menu-item">Laporan Transaksi</a>
            <a href="produk_admin.php" class="menu-item">Produk</a>
            
          <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="card-konfirmasi">
            <span class="badge-warning"> Tindakan Permanen</span>
            <h2>Hapus dari Katalog?</h2>
            <p>Apakah anda yakin ingin menghapus produk ini? Data yang sudah dihapus tidak dapat dikembalikan ke sistem.</p>
            
            <div class="produk-detail-box">
                <?php 
                $img = !empty($data['gambar']) ? '../img/'.$data['gambar'] : '../img/default.png';
                ?>
                <img src="<?php echo $img; ?>" class="img-preview" alt="Foto">
                <div class="info-text">
                    <span class="nama"><?php echo htmlspecialchars($data['nama_product']); ?></span>
                    <span class="harga">Rp <?php echo number_format($data['price'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <form action="" method="POST">
                <div class="btn-bar">
                    <button type="submit" name="konfirmasi_hapus" class="btn-action btn-danger"> Ya, Hapus</button>
                    <a href="produk_admin.php" class="btn-action btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>