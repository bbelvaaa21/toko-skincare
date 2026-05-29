<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. KONEKSI DATABASE
$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data produk dari database
$query_produk = mysqli_query($koneksi, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Koleksi Skincare Cantik</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fff1f5; /* Latar pink soft */
            margin: 0;
            padding: 0;
        }

        /* NAVBAR UTAMA */
        .navbar {
            background-color: #ffffff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ffe1e9;
        }

        .navbar-brand {
            color: #d63384;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar-menu {
            display: flex;
            gap: 20px;
        }

        .navbar-menu a {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .navbar-menu a.active {
            background-color: #fff0f3;
            color: #d63384;
            font-weight: bold;
        }

        /* CONTAINER */
        .container {
            padding: 40px;
            max-width: 1400px; /* Memastikan ruang container cukup luas */
            margin: 0 auto;
        }

        .section-title {
            color: #d63384;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        /* FIX KUNCI 5 KOLOM: Mengatur formasi grid agar pas 5 item per baris */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr); /* DIKUNCI MATI REPEAT 5 KOLOM */
            gap: 20px; /* Jarak antar kartu sedikit dirapatkan agar muat */
        }

        /* KARTU KATALOG PRODUK */
        .product-card {
            background: #ffffff;
            border: 1px solid #ffe1e9;
            border-radius: 20px;
            padding: 15px; /* Sedikit dikurangi agar hemat ruang */
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.01);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .image-container {
            width: 100%;
            height: 160px; /* Disesuaikan agar proporsional */
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
            background-color: #fafafa;
            border-radius: 15px;
            overflow: hidden;
        }

        .product-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }

        .product-name {
            font-size: 13px;
            color: #4b0082;
            font-weight: bold;
            margin: 8px 0;
            line-height: 1.4;
            min-height: 38px;
        }

        .product-price {
            color: #d63384;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .btn-cart {
            width: 100%;
            padding: 10px;
            background-color: #ffffff;
            color: #d63384;
            border: 1px solid #ffe1e9;
            border-radius: 15px;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cart:hover {
            background-color: #d63384;
            color: #ffffff;
            border-color: #d63384;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="#" class="navbar-brand">Glow Store</a>
        <div class="navbar-menu">
            <a href="#">Beranda</a>
            <a href="#" class="active">Koleksi Produk</a>
            <a href="#">Keranjang</a>
            <a href="#">Riwayat Transaksi</a>
            <a href="login.php" style="color: #4b0082; font-weight: bold;">Log Out</a> 
             <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Semua Koleksi Skincare Cantik</h2>
        
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($query_produk)) : 
                
                $gambar = '';
                if (isset($row['image'])) { $gambar = $row['image']; } 
                elseif (isset($row['gambar'])) { $gambar = $row['gambar']; }
                elseif (isset($row['foto'])) { $gambar = $row['foto']; }

                $nama_file_gambar = basename($gambar);

                $nama_produk = 'Produk Skincare';
                if (isset($row['name'])) { $nama_produk = $row['name']; } 
                elseif (isset($row['nama_produk'])) { $nama_produk = $row['nama_produk']; }
            ?>
                <div class="product-card">
                    <div>
                        <div class="image-container">
                            <?php if (!empty($nama_file_gambar)) : ?>
                                <img src="img/<?php echo $nama_file_gambar; ?>" class="product-img" alt="Produk">
                            <?php else : ?>
                                <span style="color: #ccc; font-size: 12px;">No Foto</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-name"><?php echo htmlspecialchars($nama_produk); ?></div>
                    </div>
                    
                    <div>
                        <div class="product-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
                        <button class="btn-cart">Masukkan Keranjang</button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>