<?php
$conn = mysqli_connect("localhost", "root", "", "toko_skincare");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$success = "";
$error = "";

if (isset($_POST['register'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = mysqli_real_escape_string($conn, $_POST['password']);
    $email        = $username . "@glowstore.com";

    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar, silakan buat yang lain!";
    } else {
        $query = "INSERT INTO users (nama_lengkap, username, password, email) 
                  VALUES ('$nama_lengkap', '$username', '$password', '$email')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Akun sukses dibuat! Silakan klik 'Masuk di sini'.";
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Daftar Akun</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fff0f3;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .header-bar {
            background-color: white;
            padding: 15px 50px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .logo-text {
            color: #d81b60;
            font-weight: bold;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .card-form {
            background: white;
            padding: 45px 40px;
            border-radius: 20px;
            width: 380px;
            box-shadow: 0 10px 30px rgba(216, 27, 96, 0.05);
            text-align: center;
        }

        .card-form h2 {
            margin: 0 0 5px 0;
            font-size: 32px;
            color: #2d3748;
            font-weight: 700;
        }

        .card-form .desc {
            font-size: 14px;
            color: #a0aec0;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 10px;
            box-sizing: border-box;
            background-color: #e3f2fd; 
            font-size: 15px;
            color: #2d3748;
            outline: none;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #e91e63; 
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(233, 30, 99, 0.2);
            transition: 0.2s;
        }

        .btn-submit:hover {
            background-color: #d81b60;
            transform: translateY(-1px);
        }

        .switch-text {
            margin-top: 25px;
            font-size: 13px;
            color: #a0aec0;
        }

        .switch-text a {
            color: #e91e63;
            text-decoration: none;
            font-weight: bold;
        }

        .footer-bar {
            background-color: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #a0aec0;
        }

        .footer-links a {
            color: #e91e63;
            text-decoration: none;
            margin-left: 15px;
        }

        .msg { padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; }
        .error { background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }
        .success { background-color: #f0fff4; color: #38a169; border: 1px solid #c6f6d5; }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="logo-text">Glow Store 🎀</div>
    </div>

    <div class="main-content">
        <div class="card-form">
            <h2>Glow Store 🎀</h2>
            <div class="desc">Buat akun anda sekarang untuk mulai mengoleksi skincare favorit di Glow Store.</div>

            <?php if($error != ""): ?><div class="msg error"><?php echo $error; ?></div><?php endif; ?>
            <?php if($success != ""): ?><div class="msg success"><?php echo $success; ?></div><?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" name="register" class="btn-submit">Masuk Akun ✨</button>
            </form>

            <div class="switch-text">
                Sudah punya akun sebelumnya?<br>
                <a href="login.php">Masuk di sini</a>
            </div>
        </div>
    </div>

    <div class="footer-bar">
        <div>© 2026 Glow Store. All Rights Reserved.</div>
        <div class="footer-links">
            <a href="#">Instagram</a>
            <a href="#">TikTok</a>
            <a href="#">WhatsApp CS</a>
        </div>
    </div>

</body>
</html>