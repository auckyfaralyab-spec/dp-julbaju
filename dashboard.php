<?php
session_start();
include '../includes/koneksi.php';

// Proteksi: Jika bukan admin, tendang ke login
if ($_SESSION['role'] != 'admin') {
    header("location:../index.php?pesan=bukan_admin");
    exit();
}

// Ambil Ringkasan Data (Summary)
$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM products"));
$pesanan_baru = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM orders WHERE status='pending'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Ky-Cardelle</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Dashboard Admin </h1>
    <p>Selamat Datang, <b><?php echo $_SESSION['username']; ?></b>!</p>
    <a href="../logout.php" style="color:red;">Logout</a>
    <hr>

    <div style="display: flex; gap: 20px;">
        <div style="padding: 20px; background: #f0f0f0;">
            <h3>Total Produk</h3>
            <p><?php echo $total_produk; ?> Item</p>
        </div>
        <div style="padding: 20px; background: #ffcccc;">
            <h3>Pesanan Pending</h3>
            <p><?php echo $pesanan_baru; ?> Pesanan</p>
        </div>
    </div>


    <h2>Manajemen Produk</h2>
    <a href="tambah_produk.php">[+] Tambah Produk Baru</a>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 10px;">
        <tr bgcolor="#eee">
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $produk = mysqli_query($koneksi, "SELECT * FROM products");
        while($row = mysqli_fetch_assoc($produk)){
        ?>
        <tr>
            <td><img src="../img/<?php echo $row['gambar']; ?>" width="50"></td>
            <td><?php echo $row['nama_produk']; ?></td>
            <td>Rp <?php echo number_format($row['harga']); ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td>
                <a href="edit_produk.php?id=<?php echo $row['id_produk']; ?>">Edit</a> | 
                <a href="hapus_produk.php?id=<?php echo $row['id_produk']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>



    <hr>
    <h2>Pesanan Masuk</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
        <tr bgcolor="#eee">
            <th>ID Order</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        // Menggabungkan tabel orders dengan products untuk ambil nama produk
        $orders = mysqli_query($koneksi, "SELECT orders.*, products.nama_produk FROM orders 
                                          JOIN products ON orders.id_produk = products.id_produk 
                                          ORDER BY tgl_order DESC");
        while($ord = mysqli_fetch_assoc($orders)){
        ?>
        <tr>
            <td>#<?php echo $ord['id_order']; ?></td>
            <td><?php echo $ord['nama_produk']; ?></td>
            <td><?php echo $ord['jumlah']; ?></td>
            <td>Rp <?php echo number_format($ord['total_harga']); ?></td>
            <td><b><?php echo strtoupper($ord['status']); ?></b></td>
            <td>
                <form action="update_status.php" method="POST">
                    <input type="hidden" name="id_order" value="<?php echo $ord['id_order']; ?>">
                    <select name="status_baru">
                        <option value="pending">Pending</option>
                        <option value="dikirim">Dikirim</option>
                        <option value="selesai">Selesai</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>