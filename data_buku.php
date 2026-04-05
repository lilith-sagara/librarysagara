<?php
session_start();

if (!isset($_SESSION['nickname'])) { header("Location: login.php"); exit; }
error_reporting(E_ALL); ini_set('display_errors', 1);
if (!file_exists('config.php')) { die("<h3>Error: config.php tidak ditemukan!</h3>"); }
require 'config.php';

$current_user = $_SESSION['nickname'];
$is_superadmin = ($current_user === 'sagara_admin');
$message = '';

if (isset($_GET['hapus'])) {
    if ($is_superadmin) {
        $id_hapus = (int)$_GET['hapus'];
        $query_file = "SELECT pdf_file, thumbnail, title FROM books WHERE id = $id_hapus";
        $result_file = mysqli_query($conn, $query_file);
        
        if ($result_file && mysqli_num_rows($result_file) > 0) {
            $row_file = mysqli_fetch_assoc($result_file);
            $judul_dihapus = htmlspecialchars($row_file['title']);
            $path_pdf = 'uploads/' . $row_file['pdf_file'];
            $path_thumb = 'uploads/covers/' . $row_file['thumbnail'];
            
            if (!empty($row_file['pdf_file']) && file_exists($path_pdf)) { unlink($path_pdf); }
            if (!empty($row_file['thumbnail']) && file_exists($path_thumb)) { unlink($path_thumb); }
            
            if (mysqli_query($conn, "DELETE FROM books WHERE id = $id_hapus")) {
                $message = "<div class='alert alert-success'><i class='bx bx-trash'></i> Buku <strong>'{$judul_dihapus}'</strong> berhasil dihapus permanen!</div>";
            } else {
                $message = "<div class='alert alert-danger'><i class='bx bx-error-circle'></i> Gagal menghapus dari database!</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger'><i class='bx bx-error-circle'></i> Akses Ditolak! Hanya Super Admin.</div>";
    }
}

$query = "SELECT * FROM books ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$kategori_map = [ 1 => 'Teknologi & Komputer', 2 => 'Fiksi & Sastra', 3 => 'Buku Pelajaran', 4 => 'Bisnis & Ekonomi' ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Dashboard Sagara</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --primary-light: #eff6ff; --primary-hover: #1d4ed8; --bg-color: #f1f5f9; --surface: #ffffff; --text-main: #0f172a; --text-muted: #64748b; --border: #e2e8f0; --sidebar-width: 260px; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); display: flex; min-height: 100vh; overflow-x: hidden; }
        .sidebar { width: var(--sidebar-width); background-color: var(--surface); height: 100vh; position: fixed; left: 0; top: 0; border-right: 1px solid var(--border); padding: 24px 20px; display: flex; flex-direction: column; z-index: 1000; }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 40px; padding: 0 10px; }
        .sidebar-brand i { font-size: 1.8rem; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 12px 16px; text-decoration: none; color: var(--text-muted); font-weight: 500; border-radius: 10px; transition: all 0.2s ease; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: var(--primary-light); color: var(--primary); }
        .main-content { flex: 1; margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; width: calc(100% - var(--sidebar-width)); }
        .topbar { height: 70px; background-color: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 30px; position: sticky; top: 0; z-index: 99; }
        .content { padding: 30px; flex: 1; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-size: 1.75rem; margin-bottom: 5px; }
        .page-header p { color: var(--text-muted); font-size: 0.95rem; }
        .btn-tambah { background-color: var(--primary); color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .card { background-color: var(--surface); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid var(--border); overflow: hidden; }
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 16px 24px; border-bottom: 1px solid var(--border); }
        th { background-color: #f8fafc; font-weight: 600; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; }
        .td-judul { font-weight: 600; color: var(--text-main); display: flex; align-items: center; gap: 10px;}
        .td-kategori { background-color: var(--primary-light); color: var(--primary); padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .thumb-mini { width: 40px; height: 55px; border-radius: 4px; object-fit: cover; background-color: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #94a3b8;}
        .btn-pdf { background-color: #f1f5f9; color: var(--text-main); padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; border: 1px solid var(--border); }
        .btn-hapus { color: #ef4444; font-size: 1.4rem; padding: 5px; }
        .alert { padding: 16px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* RESPONSIF HP */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; padding: 15px; border-right: none; border-bottom: 1px solid var(--border); }
            .sidebar-brand { justify-content: center; margin-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 10px; }
            .sidebar-menu li { margin: 0 !important; }
            .sidebar-menu li a { padding: 8px 12px; font-size: 0.85rem; }
            .main-content { margin-left: 0; width: 100%; }
            .topbar { padding: 0 15px; }
            .content { padding: 15px; }
            .card { padding: 0px; } /* Reset padding card untuk tabel */
            .table-responsive { display: block; width: 100%; overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand"><i class='bx bx-book-reader'></i> Sagara Lib.</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class='bx bx-grid-alt'></i> Beranda Web</a></li>
            <li><a href="data_buku.php" class="active"><i class='bx bx-book'></i> Data Buku</a></li>
            <?php if ($is_superadmin): ?>
                <li><a href="add_book.php"><i class='bx bx-message-square-add'></i> Tambah Buku</a></li>
            <?php endif; ?>
            <li><a href="settings.php"><i class='bx bx-cog'></i> Pengaturan</a></li>
            <li style="margin-top: 40px;"><a href="logout.php" style="color: #ef4444; font-weight: 600;"><i class='bx bx-log-out'></i> Keluar</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div style="flex: 1;"></div>
            <div class="user-profile" style="display: flex; align-items: center; gap: 12px; font-weight: 600;">
                <?php 
                $avatar_url = "https://ui-avatars.com/api/?name={$current_user}&background=2563eb&color=fff";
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
                <img src="<?php echo $avatar_url; ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;" alt="Profile">
            </div>
        </header>

        <div class="content">
            <?php if (!empty($message)) echo $message; ?>

            <div class="page-header">
                <div>
                    <h1>Daftar Koleksi Buku</h1>
                    <p>Manajemen semua file PDF dan data buku perpustakaan.</p>
                </div>
                <?php if ($is_superadmin): ?>
                    <a href="add_book.php" class="btn-tambah"><i class='bx bx-plus'></i> Tambah Buku Baru</a>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th><th>Judul Buku</th><th>Penulis</th><th>Kategori</th><th>File PDF</th>
                                <?php if ($is_superadmin): ?><th style="text-align: center;">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($result && mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while($row = mysqli_fetch_assoc($result)) {
                                    $kategori_text = isset($kategori_map[$row['category_id']]) ? $kategori_map[$row['category_id']] : 'Tanpa Kategori';
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td class="td-judul">
                                    <?php if (!empty($row['thumbnail']) && file_exists('uploads/covers/' . $row['thumbnail'])): ?>
                                        <img src="uploads/covers/<?php echo htmlspecialchars($row['thumbnail']); ?>" class="thumb-mini" alt="Cover">
                                    <?php else: ?>
                                        <div class="thumb-mini"><i class='bx bx-image'></i></div>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($row["title"]); ?>
                                </td>
                                <td><?php echo htmlspecialchars($row["author_name"]); ?></td>
                                <td><span class="td-kategori"><?php echo $kategori_text; ?></span></td>
                                <td>
                                    <a href="uploads/<?php echo htmlspecialchars($row["pdf_file"]); ?>" target="_blank" class="btn-pdf"><i class='bx bxs-file-pdf' style="color: #ef4444; font-size: 1.1rem;"></i> Buka PDF</a>
                                </td>
                                <?php if ($is_superadmin): ?>
                                    <td style="text-align: center;">
                                        <a href="?hapus=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('PENTING: Yakin ingin menghapus buku \'<?php echo addslashes($row['title']); ?>\'? File PDF dan Cover juga akan terhapus!');"><i class='bx bx-trash'></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                            <?php 
                                }
                            } else {
                                $colspan = $is_superadmin ? 6 : 5;
                                echo "<tr><td colspan='{$colspan}' style='text-align:center; padding:40px; color: #64748b;'>Belum ada data buku di database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>