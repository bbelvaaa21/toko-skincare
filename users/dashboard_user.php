<?php
session_start();

include '../include/koneksi.php';
$nama_user = '';
if (isset($_SESSION['user']['name'])) { $nama_user = $_SESSION['user']['name']; }
elseif (isset($_SESSION['customer']['nama'])) { $nama_user = $_SESSION['customer']['nama']; }
elseif (isset($_SESSION['username'])) { $nama_user = $_SESSION['username']; }


$query_produk = mysqli_query($koneksi, "SELECT * FROM products LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fff5f7; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-bottom: 1px solid #ffe1e9; }
        .navbar-brand { font-weight: bold; color: #d63384; font-size: 22px; text-decoration: none; }
        .navbar-menu a { text-decoration: none; color: #6c757d; font-weight: 600; font-size: 14px; padding: 8px 16px; border-radius: 20px; margin-left: 10px; }
        .navbar-menu a:hover, .navbar-menu a.active { background-color: #fff5f7; color: #d63384; }
        .btn-keluar { background-color: #fff0f3; color: #dc3545 !important; border: 1px solid #fbc4c8; }
        .btn-keluar:hover { background-color: #dc3545 !important; color: white !important; }
        
        .hero-section { background: white; border-radius: 15px; padding: 30px; margin: 30px 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #ffe1e9; display: flex; justify-content: space-between; align-items: center; }
        .hero-text h1 { color: #d63384; margin-top: 0; }
        .hero-text p { color: #6c757d; max-width: 600px; line-height: 1.6; }
        .btn-utama { display: inline-block; background-color: #d63384; color: white; text-decoration: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; margin-top: 15px; }
        
        .content-title { margin: 0 40px 20px 40px; color: #d63384; }
        .product-grid { display: flex; flex-wrap: wrap; gap: 25px; padding: 0 40px 40px 40px; }
        .product-card { background: white; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.04); width: 230px; padding: 15px; text-align: center; border: 1px solid #ffe1e9; }
        
        .product-image-wrapper { width: 100%; height: 200px; border-radius: 8px; overflow: hidden; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; }
        .product-image-wrapper img { width: 100%; height: 100%; object-fit: contain; }
        
        .product-info h3 { font-size: 15px; color: #333; margin: 12px 0 8px 0; height: 36px; overflow: hidden; }
        .product-info p { font-size: 15px; color: #d63384; font-weight: bold; margin: 0 0 15px 0; }
        .btn-keranjang { display: inline-block; background-color: #fff5f7; color: #d63384; text-decoration: none; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; border: 1px solid #ffe1e9; width: 85%; }
        .btn-keranjang:hover { background-color: #d63384; color: white; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="#" class="navbar-brand">Glow Store </a>
        <div class="navbar-menu">
            <a href="dashboard_user.php" class="active">Beranda</a>
            <a href="../produk.php">Koleksi Prduk</a>
            <a href="../
            keranjang.php">Keranjang</a>
            <a href="pembelian.php">Riwayat Transaksi</a>
           <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>
    </nav>

    <div class="hero-section">
        <div class="hero-text">
            <h1>Halo, <?php echo htmlspecialchars($nama_user); ?>!</h1>
            <p>Selamat datang kembali di rumah kecantikanmu. Yuk, isi keranjang belanjaanmu dengan produk skincare terbaik hari ini!</p>
            <a href="../produk.php" class="btn-utama">Lihat Semua Produk</a>
        </div>
        <div style="font-size: 80px; margin-right: 30px;"></div>
    </div>

    <h2 class="content-title">Rekomendasi Kosmetik Hari Ini Untukmu </h2>
    
    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($query_produk)) : ?>
            <div class="product-card">
                <div class="product-image-wrapper">
                    <img src="../img/<?php echo $row['gambar']; ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=400';" alt="Foto Produk">
                </div>
                <div class="product-info">
                    <h3><?php echo $row['nama_product']; ?></h3>
                    <p>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                    
                    <a href="../keranjang.php?action=add&id=<?php echo $row['id_product']; ?>" class="btn-keranjang">
                        Masukkan Keranjang
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>