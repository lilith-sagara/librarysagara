<?php
session_start();

if (!isset($_SESSION['nickname'])) { header("Location: login.php"); exit; }
error_reporting(E_ALL); ini_set('display_errors', 1);
require 'config.php';

$current_user = $_SESSION['nickname'];
$is_superadmin = ($current_user === 'sagara_admin');
$message = '';

$user_data = null;
if (!$is_superadmin) {
    $query_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$current_user'");
    if ($query_user && mysqli_num_rows($query_user) > 0) { $user_data = mysqli_fetch_assoc($query_user); }
}

if (isset($_POST['update_profile'])) {
    $new_username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $update_db = false;
    $namaAvatar_db = $user_data ? $user_data['avatar'] : ''; 
    
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $avaName = $_FILES['avatar']['name'];
        $avaExt = strtolower(pathinfo($avaName, PATHINFO_EXTENSION));
        if (in_array($avaExt, ['jpg', 'jpeg', 'png', 'webp'])) {
            $namaAvaBaru = 'ava_' . time() . '_' . rand(100, 999) . '.' . $avaExt;
            if (!is_dir('uploads/avatars')) { mkdir('uploads/avatars', 0755, true); }
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/avatars/' . $namaAvaBaru)) {
                $namaAvatar_db = $namaAvaBaru; $update_db = true;
            }
        } else { $message = "<div class='alert alert-danger'>Format foto harus JPG, PNG, atau WEBP!</div>"; }
    }

    if (!$is_superadmin && $new_username !== $current_user && $new_username !== '') {
        $cek_username = mysqli_query($conn, "SELECT id FROM users WHERE username = '$new_username'");
        if (mysqli_num_rows($cek_username) > 0) {
            $message = "<div class='alert alert-danger'>Username '$new_username' sudah dipakai orang lain!</div>";
        } else {
            $_SESSION['nickname'] = $new_username;
            $current_user = $new_username;
            $update_db = true;
        }
    }

    if ($update_db && empty($message)) {
        if (!$is_superadmin) {
            mysqli_query($conn, "UPDATE users SET username = '$current_user', avatar = '$namaAvatar_db' WHERE id = " . $user_data['id']);
        }
        $message = "<div class='alert alert-success'>Profil berhasil diperbarui!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Sagara Lib</title>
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
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.75rem; margin-bottom: 5px; }
        .card { background-color: var(--surface); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid var(--border); padding: 30px; margin-bottom: 30px;}
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 10px; font-size: 0.95rem; outline: none; }
        .btn-primary { background-color: var(--primary); color: white; padding: 12px 24px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .ava-preview { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-light); margin-bottom: 15px; display: block;}
        
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 15px; border-bottom: 1px solid var(--border); text-align: left; }
        th { background-color: #f8fafc; font-weight: 600; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; }
        .role-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background-color: var(--primary-light); color: var(--primary); }
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 500;}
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
            .card { padding: 20px; }
            .table-responsive { display: block; width: 100%; overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; }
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
                <li><a href="add_book.php"><i class='bx bx-message-square-add'></i> Tambah Buku</a></li>
            <?php endif; ?>
            <li><a href="settings.php" class="active"><i class='bx bx-cog'></i> Pengaturan</a></li>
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
            <div class="page-header">
                <h1>Pengaturan Akun</h1>
                <p>Sesuaikan profil dan preferensi akun Anda.</p>
            </div>

            <?php if (!empty($message)) echo $message; ?>

            <div class="card">
                <h3 style="margin-bottom: 20px;"><i class='bx bx-user'></i> Profil Saya</h3>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Foto Profil (Opsional)</label>
                        <img src="<?php echo $avatar_url; ?>" class="ava-preview" alt="Current Avatar">
                        <input type="file" name="avatar" accept="image/png, image/jpeg, image/webp">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <?php if ($is_superadmin): ?>
                            <input type="text" value="<?php echo $current_user; ?>" disabled style="background-color: #f1f5f9; color: #94a3b8;">
                            <small style="color: #ef4444; display: block; margin-top: 5px;">*Akun Super Admin tidak dapat mengganti username.</small>
                        <?php else: ?>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($current_user); ?>" required>
                        <?php endif; ?>
                    </div>
                    <button type="submit" name="update_profile" class="btn-primary"><i class='bx bx-save'></i> Simpan Perubahan</button>
                </form>
            </div>

            <?php if ($is_superadmin): ?>
            <div class="card">
                <h3 style="margin-bottom: 10px;"><i class='bx bx-group'></i> Daftar Pengguna</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Username</th><th>Role</th><th>Tanggal Mendaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Kode aman untuk menarik data user (tanpa error jika belum ada created_at)
                            $q_all_users = mysqli_query($conn, "SELECT * FROM users");
                            if ($q_all_users && mysqli_num_rows($q_all_users) > 0) {
                                while($u = mysqli_fetch_assoc($q_all_users)) {
                            ?>
                            <tr>
                                <td>#<?php echo $u['id']; ?></td>
                                <td style="font-weight: 600; display: flex; align-items: center; gap: 10px;">
                                    <?php $ava = !empty($u['avatar']) && file_exists('uploads/avatars/'.$u['avatar']) ? 'uploads/avatars/'.$u['avatar'] : "https://ui-avatars.com/api/?name={$u['username']}&background=e2e8f0&color=64748b"; ?>
                                    <img src="<?php echo $ava; ?>" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                                    <?php echo htmlspecialchars($u['username']); ?>
                                </td>
                                
                                <td><span class="role-badge"><?php echo isset($u['role']) ? strtoupper($u['role']) : 'USER'; ?></span></td>
                                
                                <td><?php echo isset($u['created_at']) ? date('d M Y, H:i', strtotime($u['created_at'])) : '-'; ?></td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center;'>Belum ada user yang mendaftar.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>