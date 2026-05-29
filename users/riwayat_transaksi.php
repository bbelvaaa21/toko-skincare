<?php
session_start();


if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: ../landingpage.php");
    exit();\
}

$username_login = $_SESSION['username'];


$data_transaksi = [
    ['nomor_nota' => 'INV-2026-005', 'tanggal_transaksi' => '2026-05-24 13:01:41', 'total_bayar' => 1850000, 'status' => 'Sukses'],
    ['nomor_nota' => 'INV-2026-004', 'tanggal_transaksi' => '2026-05-24 13:01:41', 'total_bayar' => 1450000, 'status' => 'Sukses'],
    ['nomor_nota' => 'INV-2026-003', 'tanggal_transaksi' => '2026-05-24 13:01:41', 'total_bayar' => 1850000, 'status' => 'Sukses'],
    ['nomor_nota' => 'INV-2026-002', 'tanggal_transaksi' => '2026-05-24 13:01:41', 'total_bayar' => 1450000, 'status' => 'Sukses'],
    ['nomor_nota' => 'INV-2026-001', 'tanggal_transaksi' => '2026-05-24 13:01:41', 'total_bayar' => 1850000, 'status' => 'Sukses']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Glow Store</title>
    <style>
        :root {
            --primary: #db2777;
            --bg-base: #fff1f5;
            --text-dark: #4a044e;
            --text-muted: #6b7280;
        }
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: var(--bg-base); margin: 0; padding: 0; color: var(--text-dark); }
        
        
        .navbar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 6%; box-shadow: 0 4px 15px rgba(219, 39, 119, 0.05); }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 25px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 600; font-size: 14px; }
        .nav-links a.active { color: var(--primary); border-bottom: 2px solid var(--primary); padding-bottom: 4px; }
        .btn-logout { background: #ef4444; color: white !important; padding: 8px 18px; border-radius: 50px; text-decoration: none; font-size: 13px; font-weight: bold; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
      
        .nota-box { background: white; border-radius: 24px; border: 1px solid #fce7f3; padding: 40px; box-shadow: 0 10px 30px rgba(219, 39, 119, 0.02); }
        .nota-title { font-size: 24px; font-weight: bold; color: var(--text-dark); margin-bottom: 30px; display: flex; align-items: center; gap: 10px; }
        
        
        .table-responsive { overflow-x: auto; border-radius: 14px; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background-color: var(--primary); color: white; padding: 15px; font-weight: 600; }
        td { padding: 15px; border-bottom: 1px solid #fce7f3; background: white; color: #374151; }
        tr:last-child td { border-bottom: none; }
        
       
        .status-badge { 
            background: #dcfce7; 
            color: #15803d; 
            padding: 6px 16px; 
            border-radius: 50px; 
            font-size: 13px; 
            font-weight: 600; 
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid #bbf7d0;
        }
        
        .nota-link { color: #2563eb; text-decoration: none; font-weight: bold; }
        .nota-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="dashboard_users.php" class="logo">Glow Store</a>
        <div class="nav-links">
            <a href="dashboard_users.php">Beranda</a>
            <a href="../produk.php">Koleksi Produk</a>
            <a href="../keranjang.php">Keranjang</a>
            <a href="riwayat_transaksi.php" class="active">Riwayat Transaksi</a>
           <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="nota-box">
            <div class="nota-title">Nota Riwayat Transaksi Anda</div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>No. Nota</th>
                            <th>Tanggal Belanja</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($data_transaksi as $row): 
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><a href="#" class="nota-link"><?= $row['nomor_nota']; ?></a></td>
                                <td style="color: #6b7280;"><?= $row['tanggal_transaksi']; ?></td>
                                <td style="color: #db2777; font-weight: bold;">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="status-badge">
                                        <?= $row['status']; ?> ✓
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>