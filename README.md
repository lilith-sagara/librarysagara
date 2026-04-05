# librarysagara
# 📚 Sagara Library Management System

Selamat datang di *source code* **Perpustakaan Sagara**! Aplikasi ini adalah sistem manajemen perpustakaan digital berbasis web yang dirancang untuk memudahkan pengguna dalam membaca koleksi buku berformat PDF, serta memberikan kontrol penuh kepada admin untuk mengelola data buku dan pengguna.

---

## 📝 Tentang Proyek Ini

Proyek ini dibangun sebagai bentuk dedikasi terhadap pengembangan web. Sebagai transparansi, *source code* aplikasi ini **tidak 100% ditulis manual oleh developer (manusia)**. 
Terdapat kolaborasi dengan rasio:
* **80%** Hasil pemikiran, logika dasar, desain UI/UX, dan perakitan dari Developer asli.
* **20%** Dibantu oleh AI (Kecerdasan Buatan) untuk optimalisasi kode, *debugging*, dan pelengkapan sintaks tingkat lanjut.

## 🛠️ Teknologi yang Digunakan

Aplikasi ini dibangun menggunakan *stack* teknologi yang ringan dan mudah dikembangkan:
* **HTML5 & CSS3** (Dengan tata letak yang *Responsive* untuk Desktop & Mobile)
* **JavaScript** (JS) murni untuk interaksi UI dasar
* **PHP** (Native) sebagai *Backend* / Pemrosesan logika
* **MySQL (SQL)** sebagai *Database Management System*

## 📦 Fitur Utama

1.  **Role-Based Access Control (RBAC):** Pemisahan hak akses antara **Super Admin** dan **User Biasa**.
2.  **Manajemen Buku:** Admin dapat menambah (beserta *cover* dan PDF), melihat, dan menghapus buku secara permanen dari *database* maupun *server*.
3.  **Sistem Registrasi & Login:** Pengguna baru dapat mendaftar dengan keamanan sandi yang dienkripsi (*password hashing*).
4.  **Pengaturan Profil:** Pengguna dapat mengganti *username* dan mengunggah foto profil (Avatar).
5.  **Smart Dashboard:** Fitur pencarian buku dan sistem pemutar PDF langsung di *tab* *browser*.

---

## 🚀 Cara Instalasi & Penggunaan

1.  **Siapkan Server Lokal:** Pastikan kamu sudah menginstal XAMPP, Laragon, atau aplikasi *web server* sejenisnya.
2.  **Pindahkan Folder:** Taruh folder *project* ini ke dalam direktori `htdocs` (jika menggunakan XAMPP) atau `www` (jika menggunakan Laragon).
3.  **Import Database:**
    * Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
    * Buat *database* baru dengan nama: `lilithst_perpustakaandb` (atau sesuaikan dengan yang ada di file `config.php`).
    * Pilih tab **Import**, lalu unggah file *backup* SQL yang sudah disediakan di dalam folder ini (biasanya berakhiran `.sql`).
4.  **Jalankan Aplikasi:** Buka *browser* dan akses `http://localhost/nama_folder_kamu`.

---

## 🔑 Tutorial: Cara Mengubah Akun Super Admin

Secara bawaan (*default*), *project* ini memiliki satu akun sakti (Super Admin) yang di-*hardcode* di dalam sistem demi keamanan tingkat tinggi, dengan data awal:
* **Username:** `sagara_admin`
* **Password:** `sagara123`

Jika kamu ingin **mengubah Username dan Password** tersebut sesuai keinginanmu, ikuti langkah-langkah berikut:

### Langkah 1: Mengubah Password Super Admin
1.  Buka file **`login.php`** menggunakan *Code Editor* (seperti VS Code, Sublime Text, atau Notepad++).
2.  Cari baris kode berikut (biasanya ada di bagian atas):
    ```php
    if ($username === 'sagara_admin' && $password === 'sagara123') {
    ```
3.  Ubah tulisan `sagara123` menjadi *password* baru yang kamu inginkan. 
    *(Contoh: `$password === 'rahasia123'`)*.
4.  Simpan (Save) file tersebut.

### Langkah 2: Mengubah Username Super Admin
Karena *username* ini digunakan oleh sistem untuk memblokir akses ke halaman penting, kamu harus mengubahnya di semua file yang berkaitan.
1.  Buka *Code Editor* kamu, lalu gunakan fitur **Find and Replace in Files** (Biasanya menekan tombol `Ctrl + Shift + F` atau `Cmd + Shift + F`).
2.  Di kolom **Find** (Cari), ketikkan: `sagara_admin`
3.  Di kolom **Replace** (Ganti), ketikkan *username* barumu (Contoh: `admin_utama`).
4.  Klik **Replace All** (Ganti Semua).

*(Sebagai panduan, kata `sagara_admin` biasanya tersebar di 5 file utama: `login.php`, `dashboard.php`, `data_buku.php`, `add_book.php`, dan `settings.php`)*.

Selesai! Sekarang kamu bisa *login* dengan kredensial barumu.

---
*Dibuat dengan ❤️ oleh Sagara Dev Team.*
