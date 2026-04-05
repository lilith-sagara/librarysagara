<?php
session_start();
if (!isset($_SESSION['nickname'])) { header("Location: login.php"); exit; }
error_reporting(E_ALL); ini_set('display_errors', 1);
if (!file_exists('config.php')) { die("<h3>Error: config.php tidak ditemukan!</h3>"); }
require 'config.php';

$current_user = $_SESSION['nickname'];
$is_superadmin = ($current_user === 'sagara_admin');
$message = '';

if ($is_superadmin && isset($_POST['submit_buku'])) {
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, $_POST['title']) : '';
    $author_name = isset($_POST['author_name']) ? mysqli_real_escape_string($conn, $_POST['author_name']) : '';
    $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
    $uploader_id = 1;
    $namaThumbnail_db = ""; 

    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $thumbName = $_FILES['thumbnail']['name'];
        $thumbExt = strtolower(pathinfo($thumbName, PATHINFO_EXTENSION));
        if (in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp'])) {
            $namaThumbBaru = time() . '_cover_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $thumbName);
            $lokasiThumb = 'uploads/covers/' . $namaThumbBaru;
            if (!is_dir('uploads/covers')) { mkdir('uploads/covers', 0755, true); }
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $lokasiThumb)) { $namaThumbnail_db = $namaThumbBaru; }
        } else { $message .= "<div class='alert alert-danger'>Format cover harus JPG, PNG, atau WEBP!</div>"; }
    }

    if (empty($message)) {
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $namaPdf = $_FILES['pdf_file']['name'];
            if (strtolower(pathinfo($namaPdf, PATHINFO_EXTENSION)) !== 'pdf') {
                $message = "<div class='alert alert-danger'>File buku wajib berformat PDF!</div>";
            } else {
                $namaPdfBaru = time() . '_buku_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $namaPdf);
                if (!is_dir('uploads')) { mkdir('uploads', 0755, true); }
                if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], 'uploads/' . $namaPdfBaru)) {
                    $query = "INSERT INTO books (title, author_name, description, pdf_file, thumbnail, category_id, uploader_id) VALUES ('$title', '$author_name', '$description', '$namaPdfBaru', '$namaThumbnail_db', $category_id, $uploader_id)";
                    if (mysqli_query($conn, $query)) { $message = "<div class='alert alert-success'>Buku <strong>'{$title}'</strong> berhasil ditambahkan!</div>"; } 
                    else { $message = "<div class='alert alert-danger'>Gagal Simpan: " . mysqli_error($conn) . "</div>"; }
                } else { $message = "<div class='alert alert-danger'>Gagal memindahkan file PDF.</div>"; }
            }
        } else { $message = "<div class='alert alert-danger'>Mohon pilih file PDF bukunya!</div>"; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Dashboard Sagara</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --primary-light: #eff6ff; --bg-color: #f1f5f9; --surface: #ffffff; --text-main: #0f172a; --text-muted: #64748b; --border: #e2e8f0; --sidebar-width: 260px; }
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
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.75rem; margin-bottom: 5px; }
        .page-header p { color: var(--text-muted); font-size: 0.95rem; }
        .card { background-color: var(--surface); border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); border: 1px solid var(--border); overflow: hidden; }
        .card-body { padding: 30px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .form-group.full-width { grid-column: span 2; }
        label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.9rem; color: var(--text-main); }
        input, select, textarea { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 10px; font-size: 0.95rem; outline: none; }
        textarea { resize: vertical; min-height: 120px; }
        .file-upload-wrapper { border: 2px dashed var(--border); border-radius: 10px; padding: 15px; background-color: #f8fafc; }
        .file-upload-wrapper input[type="file"] { border: none; background: transparent; padding: 0; box-shadow: none; }
        .card-footer { padding: 20px 30px; background-color: #f8fafc; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 12px; }
        .btn { padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 0.95rem; cursor: pointer; border: none; }
        .btn-light { background-color: var(--surface); color: var(--text-main); border: 1px solid var(--border); }
        .btn-primary { background-color: var(--primary); color: white; display: flex; align-items: center; gap: 8px; }
        .alert { padding: 16px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .error-container { text-align: center; padding: 60px 20px; }
        .error-icon { font-size: 5rem; color: #ef4444; margin-bottom: 20px; }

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
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand"><i class='bx bx-book-reader'></i> Sagara Lib.</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class='bx bx-grid-alt'></i> Beranda Web</a></li>
            <li><a href="data_buku.php"><i class='bx bx-book'></i> Data Buku</a></li>
            <?php if ($is_superadmin): ?>
                <li><a href="add_book.php" class="active"><i class='bx bx-message-square-add'></i> Tambah Buku</a></li>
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
            <?php if ($is_superadmin): ?>
                <div class="page-header">
                    <h1>Tambah Buku Baru</h1>
                    <p>Kelola dan tambahkan koleksi buku terbaru beserta covernya.</p>
                </div>
                <?php if (!empty($message)) echo $message; ?>
                <div class="card">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="card-body form-grid">
                            <div class="form-group full-width"><label>Judul Buku *</label><input type="text" name="title" required></div>
                            <div class="form-group"><label>Penulis *</label><input type="text" name="author_name" required></div>
                            <div class="form-group">
                                <label>Kategori Buku</label>
                                <select name="category_id">
                                    <option value="0">-- Pilih Kategori --</option><option value="1">Teknologi & Ilmu Komputer</option><option value="2">Fiksi & Sastra</option><option value="3">Buku Pelajaran</option><option value="4">Bisnis & Ekonomi</option>
                                </select>
                            </div>
                            <div class="form-group"><label>Cover / Thumbnail Buku</label><div class="file-upload-wrapper"><input type="file" name="thumbnail" accept="image/png, image/jpeg, image/webp"></div></div>
                            <div class="form-group"><label>Upload File PDF *</label><div class="file-upload-wrapper"><input type="file" name="pdf_file" accept="application/pdf" required></div></div>
                            <div class="form-group full-width"><label>Sinopsis / Deskripsi</label><textarea name="description"></textarea></div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-light" onclick="window.history.back()">Batal</button>
                            <button type="submit" name="submit_buku" class="btn btn-primary"><i class='bx bx-save'></i> Simpan Buku</button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="error-container">
                        <i class='bx bxs-lock-alt error-icon'></i>
                        <h2>Akses Ditolak</h2>
                        <p>Hanya Super Admin yang memiliki hak akses halaman ini.</p>
                        <a href="data_buku.php" class="btn btn-primary" style="display: inline-flex;">Kembali</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>