<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");


$query_p = mysqli_query($koneksi, "SELECT * FROM products LIMIT 1");
$produk = mysqli_fetch_assoc($query_p);


$nama_skincare = isset($produk['name']) ? $produk['name'] : "Guerlain Abeille Royale Youth Watery Oil";
$harga_skincare = isset($produk['price']) ? $produk['price'] : 1850000;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Keranjang Belanja</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fff1f5; margin: 0; padding: 0; }
        
       
        .navbar { background: white; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #fbcfe8; }
        .navbar h1 { color: #db2777; margin: 0; font-size: 24px; font-weight: bold; }
        .menu { display: flex; gap: 25px; align-items: center; }
        .menu a { text-decoration: none; color: #4a044e; font-weight: 600; font-size: 15px; }
        .menu a.active { color: #db2777; border-bottom: 2px solid #db2777; padding-bottom: 4px; }
        
        
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 40px; border-radius: 24px; border: 1px solid #fce7f3; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card h2 { color: #4a044e; margin-top: 0; margin-bottom: 25px; font-size: 24px; font-weight: bold; }
        
       
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #fffdfd; border: 1px solid #fff1f5; border-radius: 16px; margin-bottom: 25px; }
        .item-info h4 { margin: 0; color: #4a044e; font-size: 16px; font-weight: 600; }
        .item-info p { margin: 5px 0 0 0; color: #db2777; font-weight: bold; }
        
        /* TOTAL BOX & BUTTON */
        .total-section { display: flex; justify-content: space-between; align-items: center; border-top: 2px dashed #fbcfe8; padding-top: 20px; margin-top: 20px; }
        .total-section h3 { margin: 0; color: #4a044e; }
        .total-price { font-size: 22px; font-weight: bold; color: #db2777; }
        
        .btn-checkout { background-color: #db2777; color: white; border: none; padding: 14px 35px; font-size: 16px; font-weight: bold; border-radius: 15px; cursor: pointer; transition: 0.3s; width: 100%; margin-top: 20px; }
        .btn-checkout:hover { background-color: #be185d; }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>Glow Store </h1>
        <div class="menu">
            <a href="index.php">Beranda</a>
            <a href="produk.php">Koleksi Produk</a>
            <a href="keranjang.php" class="active"> Keranjang</a>
            <a href="users/riwayat_transaksi.php">Riwayat Transaksi</a>
            <a href="../logout.php?action=logout" class="menu-item menu-logout">Keluar / Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Keranjang Belanja Anda </h2>
            
            <div class="cart-item">
                <div class="item-info">
                    <h4><?php echo htmlspecialchars($nama_skincare); ?></h4>
                    <p>Rp <?php echo number_format($harga_skincare, 0, ',', '.'); ?></p>
                </div>
                <div style="color: #6b7280; font-weight: 600;">1 Pcs</div>
            </div>

            <div class="total-section">
                <h3>Total Pembayaran:</h3>
                <div class="total-price">Rp <?php echo number_format($harga_skincare, 0, ',', '.'); ?></div>
            </div>

            <form method="POST" action="users/transaksi.php">
                <input type="hidden" name="total_bayar" value="<?php echo $harga_skincare; ?>">
                <button type="submit" class="btn-checkout">Konfirmasi & Bayar Sekarang </button>
            </form>
        </div>
    </div>

</body>
</html>