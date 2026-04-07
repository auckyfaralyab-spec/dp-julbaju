<?php
include 'includes/koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role     = 'user'; // Secara default, orang yang daftar jadi 'user' biasa

    // ENKRIPSI PASSWORD (Wajib agar bisa login nanti)
    $password_terenkripsi = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah dipakai, cari nama lain ya!";
    } else {
        // Masukkan ke database
        $query = mysqli_query($koneksi, "INSERT INTO users (username, password, role) VALUES ('$username', '$password_terenkripsi', '$role')");
        
        if ($query) {
            header("location:index.php?pesan=berhasil_daftar");
        } else {
            $error = "Gagal mendaftar, coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Baru</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-box">
        <h2>Daftar Akun ✨</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Buat Username" required>
            <input type="password" name="password" placeholder="Buat Password" required>
            <button type="submit" name="register">Daftar Sekarang</button>
        </form>
        <p style="text-align:center; margin-top:10px;">
            Sudah punya akun? <a href="index.php">Login di sini</a>
        </p>
    </div>
</body>
</html>