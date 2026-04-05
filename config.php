<?php
// Pengaturan khusus untuk LocalWP
$host = 'localhost';
$dbname = 'local';
$username = 'root';
$password = 'root'; 

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>