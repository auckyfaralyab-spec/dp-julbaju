<?php
// Gunakan include yang konsisten
include_once '../includes/koneksi.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    // Pastikan kolom 'deskripsi' ada di tabel database kamu
    $deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : ""; 
    
    $gambar = $_FILES['gambar']['name'];
    
    // GANTI: Sesuaikan dengan folder tempat kamu menyimpan foto baju
    $target_dir = "../img/"; 
    $target_file = $target_dir . basename($gambar);

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        // GANTI: $conn menjadi $koneksi (sesuaikan dengan file koneksi.php kamu)
        $sql = "INSERT INTO products (nama_produk, harga, stok, deskripsi, gambar)
                VALUES ('$nama_produk', '$harga', '$stok', '$deskripsi', '$gambar')";
                
        if (mysqli_query($koneksi, $sql)) {
            echo "<script>alert('Produk Ky-Cardelle berhasil ditambah! ✨'); window.location='dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        echo "Gagal mengupload gambar. Pastikan folder ../img/ sudah ada!";
    }
}
?>

<div style="font-family: sans-serif; background: white; padding: 20px; border-radius: 15px; border: 1px solid #ffd1dc; width: 400px; margin: auto;">
    <h2 style="color: #ff8fa3; text-align: center;">Tambah Produk Baru 🎀</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" style="width: 100%; margin-bottom: 10px;" required><br>
        
        <label>Harga:</label><br>
        <input type="number" name="harga" style="width: 100%; margin-bottom: 10px;" required><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" style="width: 100%; margin-bottom: 10px;" required><br>
        
        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" style="width: 100%; margin-bottom: 10px;"></textarea><br>
        
        <label>Gambar Produk:</label><br>
        <input type="file" name="gambar" accept="image/*" required style="margin-bottom: 15px;"><br>
        
        <button type="submit" style="background: #ff8fa3; color: white; border: none; padding: 10px; width: 100%; border-radius: 8px; cursor: pointer;">
            Simpan Produk ✨
        </button>
    </form>
</div>