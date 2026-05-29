<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../landingpage.php");
    exit();
}

$admin_login = $_SESSION['username'];
$penjualan_terkini = [
    ['nota' => 'INV-2026-005', 'tanggal' => '2026-05-24 13:01:41', 'total' => 'Rp 1.850.000', 'status' => 'Sukses ✓'],
    ['nota' => 'INV-2026-004', 'tanggal' => '2026-05-24 13:06:20', 'total' => 'Rp 1.450.000', 'status' => 'Sukses ✓'],
    ['nota' => 'INV-2026-003', 'tanggal' => '2026-05-24 13:10:21', 'total' => 'Rp 1.850.000', 'status' => 'Sukses ✓'],
    ['nota' => 'INV-2026-002', 'tanggal' => '2026-05-25 12:00:30', 'total' => 'Rp 1.450.000', 'status' => 'Sukses ✓'],
    ['nota' => 'INV-2026-001', 'tanggal' => '2026-05-25 14:20:01', 'total' => 'Rp 1.850.000', 'status' => 'Sukses ✓']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Admin - Dashboard</title>
    <style>
        :root {
            --primary: #db2777;       /* Pink Utama Glow Store */
            --main-bg: #fff1f5;      /* Pink Sangat Muda untuk Background */
            --text-dark: #4a044e;    /* Ungu Tua untuk Tulisan */
            --pink-border: #fbcfe8;  /* Border Soft Pink */
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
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
        
        .welcome-banner { background: white; border-radius: 24px; padding: 30px 40px; border: 1px solid var(--pink-border); margin-bottom: 35px; box-shadow: 0 4px 20px rgba(219, 39, 119, 0.02); }
        .welcome-banner h1 { font-size: 26px; color: var(--text-dark); }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 24px; padding: 30px; text-align: center; border: 1px solid var(--pink-border); box-shadow: 0 4px 20px rgba(219, 39, 119, 0.01); }
        .stat-title { font-size: 11px; font-weight: bold; color: #a21caf; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; }
        .stat-value { font-size: 32px; font-weight: 800; color: #374151; margin-bottom: 5px; }
        .stat-value.total-omset { color: #16a34a; }
        .stat-sub { font-size: 12px; color: #9ca3af; }

        .table-section { background: white; border-radius: 28px; padding: 35px; border: 1px solid var(--pink-border); box-shadow: 0 4px 25px rgba(0,0,0,0.01); }
        .section-title { font-size: 20px; font-weight: bold; color: var(--text-dark); margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        
        th { color: white; background-color: var(--primary); padding: 15px 18px; font-weight: 600; }
        td { padding: 18px; border-bottom: 1px solid #fff1f5; color: #374151; }
        tr:last-child td { border-bottom: none; }
        
        .nota-code { color: #2563eb; font-weight: bold; text-decoration: none; }
        .price-text { color: var(--primary); font-weight: bold; }
        
        .status-badge { 
            background: #dcfce7; 
            color: #15803d; 
            padding: 6px 14px; 
            border-radius: 50px; 
            font-size: 12px; 
            font-weight: bold; 
            border: 1px solid #bbf7d0; 
            display: inline-block; 
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-logo">Glow Admin</div>
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="menu-item active">Dashboard Utama</a>
            <a href="manajemen_produk.php" class="menu-item">Manajemen Produk</a>
            <a href="laporan_transaksi.php" class="menu-item">Laporan Transaksi</a>
            <a href="produk_admin.php" class="menu-item">Produk</a>

            <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="welcome-banner">
            <h1>Selamat Datang, <?= htmlspecialchars($admin_login); ?>!</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Total Koleksi Produk</div>
                <div class="stat-value">10</div>
                <div class="stat-sub">Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Pesanan Masuk</div>
                <div class="stat-value">5</div>
                <div class="stat-sub">Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Total Omset Toko</div>
                <div class="stat-value total-omset">Rp 7.250.000</div>
                <div class="stat-sub">Rupiah</div>
            </div>
        </div>

        <div class="table-section">
            <div class="section-title">Aktivitas Penjualan Terkini</div>
            <table>
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Tanggal Belanja</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($penjualan_terkini as $row): ?>
                        <tr>
                            <td><a href="#" class="nota-code"><?= $row['nota']; ?></a></td>
                            <td style="color: #6b7280;"><?= $row['tanggal']; ?></td>
                            <td class="price-text"><?= $row['total']; ?></td>
                            <td><span class="status-badge"><?= $row['status']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>