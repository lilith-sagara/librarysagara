<?php
require 'config.php';

$message = '';
$message_type = '';

if (isset($_POST["register"])) {
    $username = strtolower(stripslashes($_POST["username"]));
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $confirm = mysqli_real_escape_string($conn, $_POST["confirm_password"]);

    if ($password !== $confirm) {
        $message = 'Konfirmasi password tidak cocok!';
        $message_type = 'error';
    } else {
        $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_fetch_assoc($result)) {
            $message = 'Username sudah dipakai! Pilih yang lain.';
            $message_type = 'error';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password) VALUES ('$username', '$password_hash')";
            
            if (mysqli_query($conn, $query)) {
                $message = 'Registrasi sukses! Mengalihkan ke halaman masuk...';
                $message_type = 'success';
                echo "<meta http-equiv='refresh' content='2;url=login.php'>";
            } else {
                $message = 'Gagal mendaftar: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Sagara</title>
    <style>
        /* CSS ini sama persis dengan login.php untuk konsistensi UI */
        :root { --primary: #8CE8FF; --primary-hover: #5ED6F8; --bg-dark: #0f172a; --text-light: #e2e8f0; --text-muted: #94a3b8; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { min-height: 100vh; display: flex; background-color: var(--bg-dark); overflow-x: hidden; }
        .form-section { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 40px 8%; background: var(--bg-dark); color: white; z-index: 2; }
        .image-section { flex: 1.2; background: url('https://files.catbox.moe/f3vv80.jpg') center/cover no-repeat; position: relative; transform: scaleX(-1); /* Membalik gambar agar beda feel dengan login */ }
        .image-section::after { content: ''; position: absolute; top: 0; right: 0; width: 100%; height: 100%; background: linear-gradient(to left, var(--bg-dark) 0%, transparent 100%); }
        .brand { font-size: 24px; font-weight: bold; font-style: italic; margin-bottom: 40px; color: var(--primary); }
        .title { font-size: 32px; font-weight: 600; margin-bottom: 10px; }
        .subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 30px; }
        
        .alert { padding: 12px 15px; margin-bottom: 20px; border-radius: 4px; font-size: 14px; }
        .alert.error { background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; color: #f87171; }
        .alert.success { background: rgba(140, 232, 255, 0.1); border-left: 4px solid var(--primary); color: var(--primary); }

        .input-group { margin-bottom: 15px; position: relative; }
        .input-group label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .input-group input { width: 100%; padding: 12px 16px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: white; font-size: 15px; outline: none; transition: all 0.3s ease; }
        .input-group input:focus { border-color: var(--primary); background: rgba(140, 232, 255, 0.05); box-shadow: 0 0 0 4px rgba(140, 232, 255, 0.1); }

        .btn-submit { width: 100%; padding: 14px; background: var(--primary); color: #000; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; margin-top: 15px; }
        .btn-submit:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(140, 232, 255, 0.3); }
        .switch-page { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted); }
        .switch-page a { color: var(--primary); text-decoration: none; font-weight: 600; transition: 0.3s; }
        .switch-page a:hover { text-decoration: underline; color: white; }

        @media (max-width: 900px) {
            .image-section { display: none; }
            .form-section { padding: 30px 5%; align-items: center; text-align: center; }
            .form-wrapper { width: 100%; max-width: 400px; text-align: left; }
            .brand { text-align: center; }
        }
    </style>
</head>
<body>
    <div class="form-section">
        <div class="form-wrapper">
            <div class="brand">📖 Perpustakaan Sagara</div>
            <h1 class="title">Buka Lembaran Baru</h1>
            <p class="subtitle">Daftarkan dirimu dan mulai eksplorasi jutaan kata.</p>

            <?php if ($message != '') : ?>
                <div class="alert <?= $message_type; ?>"><?= $message; ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Buat username unik" required autocomplete="off">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Buat kata sandi yang kuat" required>
                </div>
                <div class="input-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" placeholder="Ulangi kata sandi" required>
                </div>
                <button type="submit" name="register" class="btn-submit">Daftar Akun</button>
            </form>

            <div class="switch-page">
                Sudah punya akses? <a href="login.php">Masuk di sini</a>
            </div>
        </div>
    </div>
    <div class="image-section"></div>
</body>
</html>