<?php
// 1. Deklarasi variabel konfigurasi database
$host     = "localhost"; // Server lokal kamu
$user     = "root";      // Username default XAMPP
$password = "";          // Password default XAMPP (kosong)
$database = "db_jualbaju"; // NAMA DATABASE yang kamu buat di phpMyAdmin

// 2. Membuat koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// 3. Cek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    // Jika gagal, tampilkan pesan error
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// 4. Set charset agar karakter (seperti emoji atau simbol) terbaca dengan benar
mysqli_set_charset($koneksi, "utf8");

// Catatan: Jika halaman ini dibuka di browser dan tampilannya PUTIH KOSONG, 
// itu artinya KONEKSI BERHASIL.
?>