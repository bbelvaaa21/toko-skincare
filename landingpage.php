<?php
session_start();

$error_message = "";
$halaman_sekarang = isset($_GET['page']) ? $_GET['page'] : 'home';


$products = [
    ['name' => 'Chanel Sublimage L\'Extrait', 'price' => 'Rp 8.250.000', 'image' => 'img/chanel_sublimage.png'],
    ['name' => 'Dior Prestige La Crème', 'price' => 'Rp 6.400.000', 'image' => 'img/dior_prestige.png'],
    ['name' => 'Estee Lauder Advanced Night Repair', 'price' => 'Rp 2.150.000', 'image' => 'img/estee_anr.png']
];


$testimonials = [
    ['user' => 'Sisil A.', 'comment' => 'La Mer sama SK-II nya juara banget sih, bikin glowing mewah!'],
    ['user' => 'Rania Putri', 'comment' => 'Produk di Glow Store terbukti 100% original premium. Pengiriman cepat!']
];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aksi_login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    
    if (strtolower($username) === 'zivanna' && $password === 'bebelva21') {
        $_SESSION['username'] = 'zivanna';
        $_SESSION['role'] = 'user';
        
        header("Location: users/dashboard_user.php");
        exit();
        
   
    } elseif (strtolower($username) === 'keisha21' && $password === '12345') {
        $_SESSION['username'] = 'keisha21';
        $_SESSION['role'] = 'admin';
        
       
        header("Location: admin/dashboard_admin.php");
        exit();
        
    } else {
        $error_message = "Username atau Password salah sista! Silakan periksa kembali.";
        $halaman_sekarang = 'login'; 
    }
}


if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: landingpage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Luxury Skincare & Cosmetics</title>
    <style>
        :root {
            --primary: #db2777;
            --bg-base: #fff1f5;
            --text-dark: #4a044e;
            --text-muted: #6b7280;
        }
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: var(--bg-base); margin: 0; padding: 0; color: var(--text-dark); display: flex; flex-direction: column; min-height: 100vh; }
        
        
        .navbar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 6%; box-shadow: 0 4px 15px rgba(219, 39, 119, 0.05); }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 25px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 600; font-size: 14px; }
        .btn-nav-login { background: linear-gradient(90deg, var(--primary) 0%, #ec4899 100%); color: white !important; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: bold; }
        .btn-nav-logout { background: #ef4444; color: white !important; padding: 8px 18px; border-radius: 50px; text-decoration: none; font-size: 13px; font-weight: bold; }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; flex: 1; }

       
        .hero-card { background: white; border-radius: 28px; border: 1px solid #fce7f3; padding: 50px; display: grid; grid-template-columns: 1.2fr 0.8fr; align-items: center; gap: 40px; margin-bottom: 40px; }
        .hero-text h1 { font-size: 42px; margin: 0 0 15px 0; color: var(--primary); line-height: 1.2; }
        .hero-text p { color: var(--text-muted); font-size: 15px; line-height: 1.6; margin-bottom: 30px; }
        .btn-cta { background: linear-gradient(90deg, var(--primary) 0%, #ec4899 100%); color: white; border: none; padding: 14px 32px; border-radius: 50px; font-size: 15px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .hero-image { background: #ffeef2; padding: 50px; border-radius: 20px; text-align: center; color: var(--primary); font-weight: bold; border: 1px dashed #fbcfe8; }

        
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 60px; }
        .feature-card { background: white; padding: 25px; border-radius: 20px; border: 1px solid #fce7f3; text-align: center; }
        .feature-card h3 { margin: 0 0 10px 0; font-size: 16px; color: var(--primary); }
        .feature-card p { margin: 0; color: var(--text-muted); font-size: 13px; line-height: 1.5; }

        .section-title { font-size: 26px; font-weight: bold; margin-bottom: 30px; text-align: center; color: var(--primary); }

       
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 60px; }
        .product-card { background: white; border-radius: 20px; border: 1px solid #fce7f3; padding: 20px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; }
        .product-card img { width: 100%; height: 160px; object-fit: contain; background: #fafafa; border-radius: 14px; margin-bottom: 15px; padding: 5px; }
        .product-card h3 { font-size: 14px; margin: 0 0 8px 0; color: var(--text-dark); font-weight: bold; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .product-price { color: var(--primary); font-weight: bold; font-size: 14px; }

       
        .testimonial-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 40px; }
        .testimonial-card { background: white; padding: 25px; border-radius: 20px; border: 1px solid #fce7f3; box-shadow: 0 4px 15px rgba(0,0,0,0.01); }
        .testimonial-card p { font-style: italic; font-size: 13px; color: var(--text-muted); line-height: 1.6; margin: 0 0 15px 0; }
        .testimonial-user { font-weight: bold; font-size: 14px; color: var(--primary); }

        
        .login-box { background: white; padding: 40px; border-radius: 24px; border: 1px solid #fbcfe8; width: 100%; max-width: 380px; margin: 60px auto; box-shadow: 0 10px 30px rgba(219, 39, 119, 0.05); text-align: center; }
        .login-box h2 { color: var(--text-dark); margin: 0 0 5px 0; }
        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .input-group input { width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid #fbcfe8; background-color: #eff6ff; box-sizing: border-box; outline: none; }
        .btn-submit-login { width: 100%; background: linear-gradient(90deg, var(--primary) 0%, #ec4899 100%); color: white; border: none; padding: 14px; border-radius: 50px; font-size: 15px; font-weight: 700; cursor: pointer; }
        .error-box { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; text-align: left; font-weight: 600; }

        
        .footer { background: white; padding: 25px 6%; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #fce7f3; font-size: 13px; color: var(--text-muted); }
        .footer-links a { color: var(--primary); text-decoration: none; margin-left: 15px; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="landingpage.php" class="logo">Glow Store </a>
        <div class="nav-links">
            
            <?php if (isset($_SESSION['username'])): ?>
                <a href="landingpage.php?page=login" class="btn-nav-login">Login</a>
            <?php endif; ?>
            
        </div>
    </nav>

    <div class="container">
        
        <?php if ($halaman_sekarang === 'home'): ?>
            
            <div class="hero-card">
                <div class="hero-text">
                    <h1>Pancarkan Kilau Alami<br>Kulit Cantikmu </h1>
                    <p>Temukan rangkaian produk skincare dan kosmetik premium pilihan terbaik yang 100% original. Rawat skin barrier-mu dan dapatkan kulit idaman yang sehat, bersih, dan glowing setiap hari bersama kami sista.</p>
                    <a href="landingpage.php?page=login" class="btn-cta">Mulai Belanja Sekarang</a>
                </div>
                <div class="hero-image">
                    Premium Luxury Collection
                </div>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <h3>Pengiriman Cepat</h3>
                    <p>Pesanan Anda dikemas rapi dengan aman dan siap dikirim di hari yang sama.</p>
                </div>
                <div class="feature-card">
                    <h3>Layanan Ramah</h3>
                    <p>Kami siap membantu konsultasi untuk menemukan jenis skincare yang cocok untuk kulit anda.</p>
                </div>
                <div class="feature-card">
                    <h3>Transaksi Aman</h3>
                    <p>Sistem pencatatan laporan transaksi yang aman, ringkas, teratur, dan terpercaya.</p>
                </div>
            </div>

            <h2 class="section-title">Koleksi Produk Unggulan</h2>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="<?= $product['image']; ?>" alt="<?= $product['name']; ?>" onerror="this.src='https://images.unsplash.com/photo-1620916566398-39f1143ab7be?q=80&w=300';">
                        <h3><?= $product['name']; ?></h3>
                        <div class="product-price"><?= $product['price']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <h2 class="section-title">Ulasan Pelanggan Setia</h2>
            <div class="testimonial-grid">
                <?php foreach ($testimonials as $testi): ?>
                    <div class="testimonial-card">
                        <p>"<?= $testi['comment']; ?>"</p>
                        <div class="testimonial-user">👤 <?= $testi['user']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($halaman_sekarang === 'login'): ?>
            
            <div class="login-box">
                <h2>Glow Store </h2>
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Silakan login terlebih dahulu sista</p>
                
                <?php if(!empty($error_message)): ?>
                    <div class="error-box"><?= $error_message; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="hidden" name="aksi_login" value="1">
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Masukkan Username" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="•••••" required>
                    </div>
                    <button type="submit" class="btn-submit-login">Masuk Akun</button>
                </form>
            </div>

        <?php endif; ?>

    </div>

    <footer class="footer">
        <div>© 2026 <strong>Glow Store Premium</strong>. All Rights Reserved.</div>
        <div class="footer-links">
            <a href="#">Instagram</a>
            <a href="#">TikTok</a>
            <a href="#">WhatsApp CS</a>
        </div>
    </footer>

</body>
</html>