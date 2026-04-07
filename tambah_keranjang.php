<?php
session_start();

// 1. Ambil ID produk dari URL
if(isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // 2. Jika keranjang belum ada di session, buat array baru
    if(!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    // 3. Logika Tambah Jumlah: Jika sudah ada tambah 1, jika belum set ke 1
    if(isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += 1;
    } else {
        $_SESSION['keranjang'][$id_produk] = 1;
    }

    // 4. INI YANG PENTING: Memberi tahu JavaScript kalau proses BERHASIL
    // Hitung berapa total item di keranjang sekarang
    $total_isi_keranjang = count($_SESSION['keranjang']);

    echo json_encode([
        'status' => 'success',
        'total' => $total_isi_keranjang
    ]);
}
?>