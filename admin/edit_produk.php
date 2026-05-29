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

if (isset($_POST['update'])) {
    $nama_product = mysqli_real_escape_string($koneksi, $_POST['nama_product']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $stock = mysqli_real_escape_string($koneksi, $_POST['stock']);
    
    $gambar = $_FILES['gambar']['name'];
    $source = $_FILES['gambar']['tmp_name'];
    $folder = '../img/';

    if ($gambar != '') {
        move_uploaded_file($source, $folder . $gambar);
        $query_update = "UPDATE products SET nama_product='$nama_product', price='$price', stock='$stock', gambar='$gambar' WHERE id_product='$id_product'";
    } else {
        $query_update = "UPDATE products SET nama_product='$nama_product', price='$price', stock='$stock' WHERE id_product='$id_product'";
    }

    $update = mysqli_query($koneksi, $query_update);

    if ($update) {
        echo "<script>alert('Produk berhasil diperbarui!'); window.location='produk_admin.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Admin - Edit Produk</title>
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
        

        .card {
            background-color: white;
            padding: 35px 40px;
            border-radius: 24px;
            border: 1px solid #fce4ec;
            box-shadow: 0 8px 24px rgba(194, 24, 91, 0.02);
            margin-bottom: 30px;
        }

        .card h1 {
            color: var(--pink-tua);
            margin-top: 0;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--pink-tua);
            margin-bottom: 8px;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 12px 16px;
            box-sizing: border-box;
            border: 1px solid #f8bbd0;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #4e342e;
            background-color: #fff8f9;
            transition: 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--pink-utama);
            background-color: white;
            box-shadow: 0 0 8px rgba(255, 128, 171, 0.2);
        }

        .img-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #f8bbd0;
            margin-top: 10px;
            display: block;
        }

        .btn-flex {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-submit {
            background-color: var(--pink-utama);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(255, 128, 171, 0.3);
            transition: 0.2s;
        }

        .btn-submit:hover {
            background-color: #f50057;
            transform: translateY(-2px);
        }

        .btn-batal {
            background-color: #f5f5f5;
            color: #666;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 14px;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            transition: 0.2s;
        }

        .btn-batal:hover {
            background-color: #e0e0e0;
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
        <div class="card">
            <h1>Ubah Data Produk </h1>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_product">Nama Produk Skincare / Kosmetik</label>
                    <input type="text" id="nama_product" name="nama_product" value="<?php echo htmlspecialchars($data['nama_product']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="price">Harga Jual (Rp)</label>
                    <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($data['price']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="stock">Jumlah Stok</label>
                    <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($data['stock']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="gambar">Foto Produk Saat Ini</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <?php if (!empty($data['gambar'])): ?>
                        <img src="../img/<?php echo $data['gambar']; ?>" class="img-preview" alt="Preview Gambar">
                    <?php else: ?>
                        <img src="../img/default.png" class="img-preview" alt="Default Gambar">
                    <?php endif; ?>
                </div>

                <div class="btn-flex">
                    <button type="submit" name="update" class="btn-submit">Perbarui Data</button>
                    <a href="produk_admin.php" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>