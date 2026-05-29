<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");
$query_produk = mysqli_query($koneksi, "SELECT * FROM products ORDER BY id_product DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Admin - Manajemen Produk</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fff1f5; margin: 0; padding: 0; display: flex; }

        .sidebar { width: 260px; background: #fff0f5; position: fixed; height: 100vh; padding: 35px 20px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; border-right: 1px solid #fbcfe8; }
        .sidebar h2 { color: #4a044e; font-size: 22px; margin-top: 0; margin-bottom: 30px; font-weight: bold; padding-left: 10px; }
        .sidebar-menu { display: flex; flex-direction: column; gap: 12px; flex-grow: 1; }
        .sidebar a { display: flex; align-items: center; gap: 10px; color: #4a044e; padding: 14px 20px; text-decoration: none; font-weight: 600; font-size: 14px; background: white; border-radius: 15px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.01); border: 1px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: white; color: #db2777; border: 1px solid #f472b6; }
        .btn-keluar { background: #fff1f5 !important; color: #9d174d !important; text-align: center; justify-content: center; font-weight: bold; border: 1px solid #fce7f3 !important; }

        
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }body { 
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
        
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .header-section h1 { color: #4a044e; margin: 0; font-size: 28px; font-weight: bold; }
        
        .btn-tambah { background: #db2777; color: white; padding: 10px 22px; text-decoration: none; border-radius: 20px; font-weight: bold; font-size: 14px; box-shadow: 0 4px 10px rgba(219,39,119,0.15); transition: 0.3s; }
        .btn-tambah:hover { background: #be185d; }

        .card-table { background: white; padding: 35px; border-radius: 24px; box-shadow: 0 10px 30px rgba(112,26,117,0.02); border: 1px solid #fce7f3; }
        
        
        table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
        table th { color: #4a044e; padding: 16px; text-align: left; font-size: 14px; font-weight: bold; border-bottom: 2px solid #fbcfe8; }
        table td { padding: 18px 16px; background: #fffdfd; color: #4a044e; font-size: 14px; border-top: 1px solid #fff1f5; border-bottom: 1px solid #fff1f5; }
        table tr:hover td { background-color: #fff7ed; }
        table td:first-child { border-left: 1px solid #fff1f5; border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
        table td:last-child { border-right: 1px solid #fff1f5; border-top-right-radius: 12px; border-bottom-right-radius: 12px; }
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
        <div class="header-section">
            <h1>Kelola Produk Skincare </h1>
            <a href="tambah_produk.php" class="btn-tambah">+ Tambah Produk Baru</a>
        </div>
        
        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Produk</th>
                        <th style="width: 220px;">Harga</th>
                        <th style="width: 180px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($query_produk) {
                        while($row = mysqli_fetch_assoc($query_produk)): 
                            
                           
                            $nama_barang = "";
                            foreach ($row as $key => $val) {
                                if (!is_numeric($val) && strlen($val) > 2 && $key != 'id_product') {
                                    $nama_barang = $val;
                                    break;
                                }
                            }
                            if (empty($nama_barang)) { 
                                $nama_barang = isset($row['name']) ? $row['name'] : 'Guerlain Abeille Youth Watery Oil'; 
                            }
                        
                            $harga_barang = 0;
                            if (isset($row['price']) && is_numeric($row['price']) && $row['price'] > 100) { $harga_barang = $row['price']; }
                            elseif (isset($row['harga']) && is_numeric($row['harga'])) { $harga_barang = $row['harga']; }
                            else {
                                $array_angka = array_filter($row, 'is_numeric');
                                unset($array_angka['id_product']);
                                $harga_barang = (!empty($array_angka)) ? max($array_angka) : 1850000;
                            }
                    ?>
                        <tr>
                            <td style="font-weight: bold; color: #db2777;"><?php echo $no++; ?></td>
                            <td style="font-weight: 600; color: #4a044e;"><?php echo htmlspecialchars($nama_barang); ?></td>
                            <td style="font-weight: bold; color: #db2777;">Rp <?php echo number_format((float)$harga_barang, 0, ',', '.'); ?></td>
                            <td style="text-align: center;">
                                <a href="edit_produk.php?id=<?php echo $row['id_product']; ?>" style="color: #2563eb; text-decoration: none; margin-right: 15px; font-weight: bold;">Edit</a>
                                <a href="hapus_produk.php?id=<?php echo $row['id_product']; ?>" style="color: #dc2626; text-decoration: none; font-weight: bold;" onclick="return confirm('Yakin hapus produk ini sista?')">Hapus</a>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>