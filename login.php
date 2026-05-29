<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. KONEKSI KE DATABASE
$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$error = '';

// 2. PROSES LOGIN SAAT TOMBOL DIKLIK
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Mencari data user berdasarkan username yang diketik
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Cek password (jika di databasemu pakai md5, ganti menjadi: if (md5($password) === $row['password']) )
        if ($password === $row['password']) { 
            
            // Menyimpan data login ke dalam Session browser
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            
            // FITUR MULTIUSER: Membaca hak akses (role / level) dari database
            // Kode ini otomatis mendeteksi apakah nama kolom di databasemu 'role' atau 'level'
            $hak_akses = isset($row['role']) ? $row['role'] : (isset($row['level']) ? $row['level'] : 'user');
            $_SESSION['role'] = $hak_akses;

            // 3. PENGALIHAN HALAMAN SESUAI HAK AKSES
            if ($hak_akses === 'admin') {
                // Jika dia admin, dilempar ke folder admin
                header("Location: admin/dashboard_admin.php");
            } else {
                // Jika dia user biasa/customer, dilempar ke halaman utama toko
                header("Location: landingpage.php");
            }
            exit;
            
        } else {
            $error = 'Password salah sista, coba cek lagi ya!';
        }
    } else {
        $error = 'Username tidak ditemukan!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Glow Store</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fff1f5; /* Background pink soft */
            margin: 0; padding: 0;
            display: flex; flex-direction: column; min-height: 100vh;
        }
        .header-brand { padding: 20px 40px; color: #d63384; font-size: 22px; font-weight: bold; }
        .wrapper { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        
        /* KOTAK PUTIH LOGIN */
        .login-card {
            background: #ffffff; padding: 40px 35px; border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.01); width: 380px;
            border: 1px solid #ffe1e9; text-align: center;
        }
        .login-card h2 { color: #4b0082; margin: 0 0 5px 0; font-size: 24px; }
        .login-card p { color: #6c757d; font-size: 14px; margin-bottom: 25px; margin-top: 0; }
        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; color: #4b0082; font-weight: 600; margin-bottom: 6px; }
        .input-group input {
            width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0;
            background-color: #f0f4f9; border-radius: 12px; outline: none; font-size: 14px;
        }
        
        /* TOMBOL PINK */
        .btn-masuk {
            width: 100%; padding: 14px; background-color: #d63384; color: white;
            border: none; border-radius: 25px; font-weight: bold; font-size: 15px; cursor: pointer; margin-top: 10px;
        }
        .btn-masuk:hover { background-color: #c2185b; }
        
        /* LINK REGISTER */
        .register-link { margin-top: 20px; font-size: 13px; color: #6c757d; }
        .register-link a { color: #d63384; text-decoration: none; font-weight: bold; }
        .register-link a:hover { text-decoration: underline; }
        
        .alert-error { background-color: #fff5f5; color: #e53e3e; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; border: 1px solid #fed7d7; }
        
        /* FOOTER BAWAH */
        .footer { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background-color: #ffffff; font-size: 12px; color: #6c757d; border-top: 1px solid #ffe1e9; }
        .footer a { color: #d63384; text-decoration: none; margin-left: 15px; }
    </style>
</head>
<body>

    <div class="header-brand">Glow Store</div>

    <div class="wrapper">
        <div class="login-card">
            <h2>Glow Store</h2>
            <p>Silakan login terlebih dahulu sista</p>
            
            <?php if (!empty($error)) : ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username..." required>
                </div>
                
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password..." required>
                </div>
                
                <button type="submit" name="login" class="btn-masuk">Masuk Akun</button>
                
                <div class="register-link">
                    Belum punya akun? <a href="register.php">Daftar di sini sista</a>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <div>© 2026 <b>Glow Store Premium</b>. All Rights Reserved.</div>
        <div>
            <a href="#">Instagram</a>
            <a href="#">TikTok</a>
            <a href="#">WhatsApp CS</a>
        </div>
    </div>

</body>
</html>