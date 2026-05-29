<?php

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php"); 
    exit(); 
}

include 'include/koneksi.php';

$nama_pelanggan = $_SESSION['nama_lengkap'] ?? 'Sista';

$query_rekomendasi = @mysqli_query($koneksi, "SELECT * FROM products WHERE stock > 0 ORDER BY RAND() LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Ruang Belanja Sista </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-utama: #ff80ab;    /* Soft Pink Cerah */
            --pink-sidebar: #f8bbd0;  /* Pastel Sweet Pink */
            --pink-bg: #fff5f7;       /* Soft Pink Muted Background */
            --pink-tua: #c2185b;      /* Dusty Rose untuk Teks & Judul */
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--pink-bg);
            color: #4a148c;
        }

        .navbar {
            background-color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(194, 24, 91, 0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #fce4ec;
        }

        .navbar .logo {
            font-size: 22px;
            font-weight: 700;
            color: var(--pink-tua);
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #4a148c;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.2s;
        }

        .nav-menu a:hover, .nav-menu a.active {
            color: var(--pink-utama);
        }

        .btn-logout {
            background-color: #ffebee;
            color: #c62828 !important;
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid #ffcdd2;
        }

        .btn-logout:hover {
            background-color: #c62828 !important;
            color: white !important;
        }

        
        .welcome-banner {
            background-color: white;
            margin: 40px 6% 30px;
            padding: 40px;
            border-radius: 30px;
            border: 1px solid #fce4ec;
            box-shadow: 0 8px 24px rgba(194, 24, 91, 0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text h1 {
            color: var(--pink-tua);
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: 700;
        }

        .welcome-text p {
            color: #6d4c41;
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
        }

        .btn-katalog {
            background-color: var(--pink-utama);
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            margin-top: 20px;
            box-shadow: 0 4px 12px rgba(255, 128, 171, 0.25);
            transition: background-color 0.2s;
        }

        .btn-katalog:hover {
            background-color: #f50057;
        }

    
        .main-section {
            padding: 20px 6% 60px;
        }

        .section-title {
            color: var(--pink-tua);
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #fce4ec;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(194, 24, 91, 0.06);
        }

        .product-image-wrapper {
            width: 100%;
            height: 150px;
            border-radius: 16px;
            overflow: hidden;
            background-color: var(--pink-bg);
            margin-bottom: 15px;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-name {
            font-size: 15px;
            font-weight: 700;
            color: #4a148c;
            margin: 0 0 10px 0;
            height: 44px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--pink-tua);
            margin-top: auto;
            margin-bottom: 15px;
            display: block;
        }

        .btn-add-cart {
            background-color: #fff5f7;
            color: var(--pink-tua);
            text-align: center;
            text-decoration: none;
            padding: 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid #fce4ec;
            transition: all 0.2s;
        }

        .btn-add-cart:hover {
            background-color: var(--pink-utama);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="homepages.php" class="logo">Glow Store 🎀</a>
        <div class="nav-menu">
            <a href="homepages.php" class="active">Beranda</a>
            <a href="produk.php">Koleksi Produk</a>
            <a href="#">🛍️ Keranjang</a>
            <a href="riwayat_Transaksi.php">📜 Riwayat Transaki</a>
            <a href="users/pembelian.php?action=tambah&id=<?php echo $row['id_product']; ?>" style="background-color: #ff80ab; color: white; padding: 10px 20px; text-decoration: none; border-radius: 10px; font-weight: bold; display: inline-block;">
    🛒 Masukkan Keranjang
</a>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </nav>

    <header class="welcome-banner">
        <div class="welcome-text">
            <h1>Halo, welcome to Glow store ✨</h1>
            <p>Selamat datang di rumah kecantikanmu. Hari ini adalah hari yang sempurna untuk merawat dan memanjakan kulit wajah agar tetap sehat alami. Yuk, intip promo produk kecantikan terbaru kami!</p>
            <a href="produk.php" class="btn-katalog">Lihat Semua Produk 🧴</a>
        </div>
        <div style="font-size: 80px; padding-right: 20px;">🛍️</div>
    </header>

    <main class="main-section">
        <h2 class="section-title">Rekomendasi Pilihan Hari Ini Untukmu 🌸</h2>
        
        <div class="product-grid">
            <?php 
            if ($query_rekomendasi && mysqli_num_rows($query_rekomendasi) > 0):
                while($p = mysqli_fetch_assoc($query_rekomendasi)): 
                    $img = !empty($p['gambar']) ? 'img/'.$p['gambar'] : 'img/default.png';
            ?>
            <div class="product-card">
                <div class="product-image-wrapper">
                    <img src="<?php echo $img; ?>" alt="Foto Produk">
                </div>
                <h3 class="product-name"><?php echo htmlspecialchars($p['nama_product']); ?></h3>
                <span class="product-price">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></span>
                <a href="transaksi.php?id=<?php echo $p['id_product']; ?>" class="btn-add-cart">🛒 Masukkan Keranjang</a>
            </div>
            <?php 
                endwhile; 
            else: 
            ?>
            <div style="grid-column: 1 / -1; text-align: center; color: var(--pink-tua); padding: 30px; font-style: italic;">
                Belum ada produk yang direkomendasikan saat ini.
            </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>