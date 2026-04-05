<?php
session_start();

// Kalau sudah login, langsung lempar ke dashboard
if (isset($_SESSION['nickname'])) {
    header("Location: dashboard.php");
    exit;
}

require 'config.php';
$error = '';
$login_success = false; // Variabel baru untuk penanda berhasil login

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // 1. Bypass khusus Super Admin Sagara
    if ($username === 'sagara_admin' && $password === 'sagara123') {
        $_SESSION['nickname'] = 'sagara_admin';
        $login_success = true; // Ubah status jadi berhasil
    } else {
        // 2. Cek Login dari Database (Untuk Member / User Biasa)
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $row['password'])) {
                $_SESSION['nickname'] = $row['username'];
                $login_success = true; // Ubah status jadi berhasil
            } else {
                $error = 'Password salah!';
            }
        } else {
            if ($username !== 'sagara_admin') {
                $error = 'Username tidak ditemukan!';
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
    <title>Login - Perpustakaan Sagara</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg-main: #0f172a; --bg-card: #1e293b; --primary: #3b82f6; --primary-hover: #2563eb; --text-light: #f8fafc; --text-muted: #94a3b8; --border: #334155; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-main); color: var(--text-light); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; overflow: hidden; }
        
        /* FORM LOGIN CSS */
        .login-card { background-color: var(--bg-card); width: 100%; max-width: 400px; padding: 40px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 10px 30px rgba(0,0,0,0.5); text-align: center; position: relative; z-index: 1;}
        .login-card h1 { font-size: 1.8rem; margin-bottom: 10px; color: var(--text-light); }
        .login-card p { color: var(--text-muted); margin-bottom: 30px; font-size: 0.95rem; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-muted); }
        .form-group input { width: 100%; padding: 14px 16px; background-color: var(--bg-main); border: 1px solid var(--border); border-radius: 10px; color: var(--text-light); font-size: 1rem; outline: none; transition: 0.3s; }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(59,130,246,0.2); }
        .btn-login { width: 100%; padding: 14px; background-color: var(--primary); color: white; border: none; border-radius: 10px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background-color: var(--primary-hover); }
        .alert { background-color: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 12px; border-radius: 8px; border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 20px; font-size: 0.9rem; }
        .link-bawah { margin-top: 25px; font-size: 0.95rem; color: var(--text-muted); }
        .link-bawah a { color: var(--primary); text-decoration: none; font-weight: 600; }
        .link-bawah a:hover { text-decoration: underline; }

        /* ========================================= */
        /* CSS ANIMASI LOADING CUTE SETELAH LOGIN    */
        /* ========================================= */
        .loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: var(--bg-main);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* Efek muncul perlahan */
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }

        .loading-overlay h2 {
            font-size: 2rem;
            color: var(--text-light);
            margin-top: 20px;
            font-weight: 800;
        }

        .loading-overlay p {
            color: var(--text-muted);
            margin-top: 10px;
            font-size: 1.1rem;
        }

        /* Ikon Buku Loncat-Loncat */
        .cute-icon {
            font-size: 6rem;
            color: var(--primary);
            animation: bounce 1s infinite alternate cubic-bezier(0.5, 0.05, 1, 0.5);
        }

        /* Bayangan Ikon biar tambah realistis */
        .shadow {
            width: 50px; height: 10px;
            background-color: rgba(0,0,0,0.3);
            border-radius: 50%;
            margin-top: 20px;
            animation: scaleShadow 1s infinite alternate cubic-bezier(0.5, 0.05, 1, 0.5);
        }

        @keyframes bounce {
            0% { transform: translateY(0); }
            100% { transform: translateY(-30px); }
        }
        @keyframes scaleShadow {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(0.6); opacity: 0.3; }
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }
    </style>
</head>
<body>

    <?php if ($login_success): ?>
        <div class="loading-overlay">
            <i class='bx bx-book-heart cute-icon'></i>
            <div class="shadow"></div>
            <h2>Yeay! Berhasil Masuk 🎉</h2>
            <p>Menyiapkan perpustakaan untukmu...</p>
        </div>

        <script>
            // Tahan layar selama 3 detik (3000 ms), lalu lempar ke dashboard
            setTimeout(function() {
                window.location.href = 'dashboard.php';
            }, 3000);
        </script>
    <?php endif; ?>


    <div class="login-card" style="display: <?php echo $login_success ? 'none' : 'block'; ?>">
        <i class='bx bx-book-reader' style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
        <h1>Sagara Login</h1>
        <p>Silakan masuk ke akun Anda.</p>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn-login">Masuk</button>
        </form>

        <div class="link-bawah">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>

</body>
</html>