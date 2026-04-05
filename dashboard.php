<?php
session_start();

// Redirect ke login jika belum login
if (!isset($_SESSION['nickname'])) {
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!file_exists('config.php')) {
    die("<h3>Error: File config.php tidak ditemukan!</h3>");
}
require 'config.php';

$query = "SELECT * FROM books ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$current_user = isset($_SESSION['nickname']) ? $_SESSION['nickname'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Sagara</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg-main: #0f172a; --bg-card: #1e293b; --primary: #3b82f6; --primary-hover: #2563eb; --text-light: #f8fafc; --text-muted: #94a3b8; --border: #334155; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-main); color: var(--text-light); min-height: 100vh; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 5%; background-color: rgba(15, 23, 42, 0.9); backdrop-filter: blur(10px); position: sticky; top: 0; z-index: 100; border-bottom: 1px solid var(--border); }
        .nav-brand { display: flex; align-items: center; gap: 10px; font-size: 1.5rem; font-weight: 800; color: var(--text-light); text-decoration: none; }
        .nav-brand i { color: var(--primary); font-size: 1.8rem; }
        .nav-links { display: flex; gap: 30px; list-style: none; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); }
        .nav-profile { display: flex; align-items: center; gap: 15px; }
        .nav-profile span { font-weight: 600; font-size: 0.95rem; }
        .nav-profile img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--primary); object-fit: cover; }
        .btn-logout-nav { display: flex; align-items: center; justify-content: center; color: #ef4444; font-size: 1.5rem; text-decoration: none; margin-left: 5px; transition: transform 0.2s; }
        .btn-logout-nav:hover { transform: scale(1.1); color: #dc2626; }
        .hero { padding: 60px 5%; text-align: center; background: radial-gradient(circle at 50% -20%, #1e293b, transparent 60%); }
        .hero h1 { font-size: 2.5rem; margin-bottom: 15px; font-weight: 800; }
        .hero p { color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem; }
        .search-container { max-width: 600px; margin: 0 auto; position: relative; }
        .search-container input { width: 100%; padding: 16px 24px; padding-left: 50px; border-radius: 30px; border: 1px solid var(--border); background-color: var(--bg-card); color: var(--text-light); font-size: 1rem; outline: none; transition: 0.3s; }
        .search-container input:focus { border-color: var(--primary); box-shadow: 0 0 15px rgba(59, 130, 246, 0.3); }
        .search-container i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 1.2rem; }
        .section-title { padding: 0 5%; margin-bottom: 30px; font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; padding: 0 5% 60px 5%; }
        .book-card { background-color: var(--bg-card); border-radius: 16px; overflow: hidden; border: 1px solid var(--border); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; position: relative; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5); border-color: var(--primary); }
        .book-cover { height: 250px; background-color: #334155; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .book-card:hover .book-cover img { transform: scale(1.05); }
        .book-cover i { font-size: 4rem; color: rgba(255, 255, 255, 0.2); }
        .category-badge { position: absolute; top: 15px; right: 15px; background-color: rgba(15, 23, 42, 0.8); backdrop-filter: blur(5px); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; z-index: 2; }
        .book-info { padding: 20px; flex: 1; display: flex; flex-direction: column; }
        .book-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 5px; color: var(--text-light); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .book-author { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; }
        .book-rating { color: #fbbf24; font-size: 0.9rem; margin-bottom: 15px; }
        .btn-read { margin-top: auto; display: block; text-align: center; background-color: var(--primary); color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; transition: 0.3s; }
        .btn-read:hover { background-color: var(--primary-hover); }
        .btn-read i { margin-right: 5px; }
        
        /* RESPONSIF HP UNTUK DASHBOARD */
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 15px; padding: 15px; }
            .nav-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; width: 100%; }
            .hero h1 { font-size: 1.8rem; }
            .book-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; padding: 0 15px 40px 15px; }
            .book-cover { height: 200px; }
            .book-info { padding: 15px; }
            .nav-profile span { display: none; } 
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="dashboard.php" class="nav-brand">
            <i class='bx bx-book-reader'></i> Sagara
        </a>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Beranda</a></li>
            <li><a href="data_buku.php">Dashboard Admin</a></li>
        </ul>
        <div class="nav-profile">
            <?php 
            $avatar_url = "https://ui-avatars.com/api/?name={$current_user}&background=3b82f6&color=fff";
            if ($current_user !== 'sagara_admin') {
                $q_ava = mysqli_query($conn, "SELECT avatar FROM users WHERE username = '$current_user'");
                if ($q_ava && mysqli_num_rows($q_ava) > 0) {
                    $row_ava = mysqli_fetch_assoc($q_ava);
                    if (!empty($row_ava['avatar']) && file_exists('uploads/avatars/' . $row_ava['avatar'])) {
                        $avatar_url = 'uploads/avatars/' . $row_ava['avatar'];
                    }
                }
            }
            ?>
            <span><?php echo ucfirst($current_user); ?></span>
            <img src="<?php echo $avatar_url; ?>" alt="Profile">
            <a href="logout.php" class="btn-logout-nav" title="Keluar"><i class='bx bx-log-out-circle'></i></a>
        </div>
    </nav>

    <section class="hero">
        <h1>Selamat Datang di Perpustakaan Sagara</h1>
        <p>Temukan jutaan buku, jurnal, dan referensi untuk menemani perjalanan belajarmu.</p>
        <div class="search-container">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Cari judul buku, penulis, atau topik...">
        </div>
    </section>

    <h2 class="section-title"><i class='bx bx-trending-up' style="color: var(--primary);"></i> Koleksi Terbaru</h2>

    <div class="book-grid">
        <?php 
        $kategori_map = [ 1 => 'Teknologi', 2 => 'Fiksi', 3 => 'Pelajaran', 4 => 'Bisnis' ];

        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $cover_color = !empty($row['cover_color']) ? htmlspecialchars($row['cover_color']) : '#334155';
                $kategori = isset($kategori_map[$row['category_id']]) ? $kategori_map[$row['category_id']] : 'Buku';
        ?>
        <div class="book-card">
            <div class="book-cover" style="background-color: <?php echo $cover_color; ?>;">
                <span class="category-badge"><?php echo $kategori; ?></span>
                <?php if (!empty($row['thumbnail']) && file_exists('uploads/covers/' . $row['thumbnail'])) { ?>
                    <img src="uploads/covers/<?php echo htmlspecialchars($row['thumbnail']); ?>" alt="Cover Buku">
                <?php } else { echo "<i class='bx bx-book-alt'></i>"; } ?>
            </div>
            <div class="book-info">
                <h3 class="book-title"><?php echo htmlspecialchars($row["title"]); ?></h3>
                <p class="book-author"><?php echo htmlspecialchars($row["author_name"]); ?></p>
                <div class="book-rating"><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star-half'></i></div>
                <a href="uploads/<?php echo htmlspecialchars($row["pdf_file"]); ?>" target="_blank" class="btn-read"><i class='bx bx-book-open'></i> Baca Buku</a>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<p style='grid-column: 1 / -1; text-align: center; color: var(--text-muted); margin-top: 50px;'>Belum ada buku yang tersedia di perpustakaan.</p>";
        }
        ?>
    </div>
</body>
</html>