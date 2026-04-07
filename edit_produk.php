<?php
session_start();
include_once '../includes/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../index.php");
    exit();
}

// 1. Ambil ID produk dari URL (id_produk sesuai database kamu)
$id_produk = $_GET['id'] ?? 0; 

// 2. Ambil data produk berdasarkan ID untuk mengisi form
$query = mysqli_query($koneksi, "SELECT * FROM products WHERE id_produk = '$id_produk'");
$product = mysqli_fetch_assoc($query);

// Jika produk tidak ditemukan
if (!$product) {
    echo "<script>alert('Produk Ky-Cardelle tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit();
}

// 3. Proses Update saat tombol Simpan ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    $gambar_final = $product['gambar']; // Default pakai gambar lama
    $gambar_baru = $_FILES['gambar']['name'];
    $target_dir = "../img/"; // Lokasi folder foto kamu

    // Logika jika admin upload gambar baru
    if (!empty($gambar_baru)) {
        $target_file = $target_dir . basename($gambar_baru);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            $gambar_final = $gambar_baru;
        }
    }

    // Query UPDATE data ke database
    $sql_update = "UPDATE products SET 
                   nama_produk = '$nama_produk', 
                   harga = '$harga', 
                   stok = '$stok', 
                   deskripsi = '$deskripsi', 
                   gambar = '$gambar_final' 
                   WHERE id_produk = '$id_produk'";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "<script>alert('Produk $nama_produk berhasil diperbarui! ✨'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Ky-Cardelle Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #fff5f7; padding: 40px; margin: 0; }
        .edit-box { background: white; padding: 30px; border-radius: 20px; border: 1px solid #ffd1dc; width: 450px; margin: auto; box-shadow: 0 10px 25px rgba(255, 182, 193, 0.2); }
        h2 { color: #ff8fa3; text-align: center; margin-bottom: 25px; }
        label { display: block; margin: 15px 0 5px; color: #666; font-size: 14px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; border: 1px solid #ffd1dc; border-radius: 10px; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus, textarea:focus { border-color: #ff8fa3; box-shadow: 0 0 5px rgba(255, 143, 163, 0.3); }
        .btn-update { width: 100%; padding: 14px; background: #ff8fa3; color: white; border: none; border-radius: 10px; margin-top: 25px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; }
        .btn-update:hover { background: #ff758f; transform: translateY(-2px); }
        .current-img-info { background: #fffcfd; padding: 10px; border-radius: 10px; border: 1px dashed #ffd1dc; margin-top: 10px; text-align: center; }
        .btn-batal { display: block; text-align: center; margin-top: 15px; color: #bbb; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="edit-box">
    <h2>Edit Produk 🎀</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= $product['nama_produk']; ?>" required>

        <label>Harga (Rp)</label>
        <input type="number" name="harga" value="<?= $product['harga']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $product['stok']; ?>" required>

        <label>Deskripsi Produk</label>
        <textarea name="deskripsi" rows="4"><?= $product['deskripsi']; ?></textarea>

        <label>Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
        <input type="file" name="gambar" accept="image/*">
        
        <div class="current-img-info">
            <p style="margin: 0 0 5px 0; font-size: 11px; color: #ff8fa3;">Gambar Aktif saat ini:</p>
            <img src="../img/<?= $product['gambar']; ?>" width="120" style="border-radius: 8px;">
            <p style="margin: 5px 0 0 0; font-size: 10px; color: #999;"><?= $product['gambar']; ?></p>
        </div>

        <button type="submit" class="btn-update">Simpan Perubahan ✨</button>
        <a href="dashboard.php" class="btn-batal">← Batal dan Kembali</a>
    </form>
</div>

</body>
</html>