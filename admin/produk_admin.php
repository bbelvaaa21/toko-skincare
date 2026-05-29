<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$query_produk = mysqli_query($koneksi, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Admin - Glow Store</title>
    <style>
        * {
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #fff1f5; /* Background pink sangat muda */
            margin: 0; 
            padding: 0; 
            display: flex;
            min-height: 100vh;
        }
        
        /* SIDEBAR SESUAI GAMBAR BARU */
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
            gap: 15px; /* Jarak antar menu */
        }
        
        .menu-item { 
            display: block; 
            padding: 15px 25px; 
            background-color: #ffffff; /* Kotak Putih */
            color: #4b0082; /* Warna teks ungu gelap */
            text-decoration: none; 
            font-weight: 600; 
            font-size: 14px; 
            border-radius: 15px; /* Melengkung sesuai gambar */
            border: 2px solid transparent;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: 0.3s;
        }
        
        .menu-item:hover { 
            border-color: #d63384; 
            color: #d63384; 
        }
        
        /* Menu Aktif dengan Border Pink */
        .menu-item.active { 
            border-color: #d63384; 
            color: #d63384; 
            background-color: #ffffff;
        }
        
        .menu-logout { 
            color: #4b0082; 
        }

        /* AREA KONTEN UTAMA */
        .main-content {
            margin-left: 280px;
            padding: 50px 40px;
            flex: 1;
            width: calc(100% - 280px);
        }
        
        .content-title { 
            color: #333333; 
            margin-top: 0;
            margin-bottom: 30px; 
            font-size: 26px;
            font-weight: bold;
        }

        /* TABEL LIST ADMIN */
        .table-container {
            background-color: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            border: 1px solid #ffe1e9;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .data-table th {
            background-color: #d63384; /* Header Pink */
            color: #ffffff;
            padding: 18px 20px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .data-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #fff5f7;
            color: #555;
            font-size: 14px;
            vertical-align: middle;
        }

        .product-img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ffe1e9;
        }

        .price-bold {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-logo">Glow Admin</div>
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="menu-item">Dashboard Utama</a>
            <a href="manajemen_produk.php" class="menu-item">Manajemen Produk</a>
            <a href="laporan_transaksi.php" class="menu-item">Laporan Transaksi</a>
            <a href="produk_admin.php" class="menu-item active">Produk</a>
           <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>

    <div class="main-content">
        <h2 class="content-title">Daftar Produk Toko</h2>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th style="width: 110px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th style="width: 100px;">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query_produk)) : 
                        $nama_file = basename($row['gambar']);
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                             <img src="../img/<?php echo $nama_file; ?>" class="product-img" alt="Foto">
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_product']); ?></td>
                            <td class="price-bold">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['stock']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>