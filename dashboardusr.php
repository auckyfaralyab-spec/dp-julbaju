<?php
session_start();
include '../includes/koneksi.php';

// Proteksi Session: Pastikan hanya user yang sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit();
}

// LOGIKA PAGINASI
$jumlahDataPerHalaman = 6;
$totalData = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM products"));
$jumlahHalaman = ceil($totalData / $jumlahDataPerHalaman);
$halamanAktif = (isset($_GET['halaman'])) ? $_GET['halaman'] : 1;
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

$products = mysqli_query($koneksi, "SELECT * FROM products LIMIT $awalData, $jumlahDataPerHalaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Katalog Produk - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header style="display: flex; justify-content: space-between; align-items: center; padding: 20px;">
        <h2>Ky-Cardelle 🎀</h2>
        <nav>
            <a href="keranjang.php">🛒 Keranjang (<?php echo isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0; ?>)</a> | 
            <a href="../logout.php">Logout</a>
        </nav>
    </header>

    <div class="product-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 20px;">
        <?php while($row = mysqli_fetch_assoc($products)) : ?>
        <div class="card-product" style="background: white; border-radius: 15px; padding: 15px; border: 1px solid #ffe4e8; text-align: center;">
            <img src="../img/<?php echo $row['gambar']; ?>" style="width: 100%; border-radius: 10px; height: 200px; object-fit: cover;">
            <h4 style="margin: 10px 0;"><?php echo $row['nama_produk']; ?></h4>
            <p style="color: #ff8fa3; font-weight: bold;">Rp <?php echo number_format($row['harga']); ?></p>
            <button onclick="tambahKeranjang(<?php echo $row['id_produk']; ?>)" class="btn">Add to Cart</button>
        </div>
        <?php endwhile; ?>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <?php for($i = 1; $i <= $jumlahHalaman; $i++) : ?>
            <a href="?halaman=<?php echo $i; ?>" style="padding: 5px 10px; background: <?php echo ($i == $halamanAktif) ? '#ff8fa3' : '#eee'; ?>; color: white; border-radius: 5px;"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>

    <script>
    function tambahKeranjang(id) {
        // Mengirim data ke file proses tanpa reload halaman
        fetch('tambah_keranjang.php?id=' + id)
        .then(response => response.text())
        .then(data => {
            alert('Produk berhasil ditambah ke keranjang! ✨');
            location.reload(); // Refresh untuk update angka di header
        });
    }
    
    <button onclick="tambahKeKeranjang(<?php echo $p['id_produk']; ?>)" class="btn-beli">
    Add to Cart 🛒
</button>


function tambahKeKeranjang(id) {
    // Memanggil file tambah_keranjang.php dengan metode Fetch
    fetch('tambah_keranjang.php?id=' + id)
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            alert(data.message);
            // Update tulisan jumlah keranjang di Header (jika ada id="cart-count")
            document.getElementById('cart-count').innerText = data.total;
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
</body>
</html>