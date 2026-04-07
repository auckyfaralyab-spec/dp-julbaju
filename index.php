<?php
session_start();



include 'includes/koneksi.php';

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
        // 2. Cek Password
        if (password_verify($password, $data['password'])) {
            
            // 3. Simpan Session
            $_SESSION['id']       = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role']; // Ini yang membedakan admin/user
            $_SESSION['status']   = "login";

            // 4. PENGECEKAN ROLE UNTUK REDIRECT
            if ($data['role'] == "admin") {
                header("location:admin/dashboard.php");
            } else {
                header("location:user/dashboardusr.php");
            }
            exit();

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Baju</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #fff5f7; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: white;
            border: 1px solid #ffd1dc; 
            padding: 30px; 
            border-radius: 15px; 
            width: 350px; 
            box-shadow: 0 8px 20px rgba(255, 182, 193, 0.2);
        }
        h2 { text-align: center; color: #ff8fa3; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input { 
            width: 100%; padding: 12px; margin-bottom: 15px; 
            border: 1px solid #ffd1dc; border-radius: 8px; 
            box-sizing: border-box; outline: none;
        }
        input:focus { border-color: #ff8fa3; }
        button { 
            width: 100%; padding: 12px; background: #ff8fa3; color: white; 
            border: none; border-radius: 8px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }
        button:hover { background: #ff758f; }
        .error { 
            background: #ffe5e9; color: #d63031; padding: 10px;
            border-radius: 5px; font-size: 13px; margin-bottom: 15px; 
            text-align: center; border: 1px solid #ffcad1;
        }
        .register-link { text-align: center; margin-top: 20px; font-size: 14px; color: #888; }
        .register-link a { color: #ff8fa3; text-decoration: none; font-weight: bold; }
        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Ky-Cardelle</h2>
    
    <?php if(!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>
        
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
        
        <button type="submit" name="login">Masuk</button>
    </form>

    <div class="register-link">
        Belum punya akun? <a href="register.php">Daftar Sekarang</a>
    </div>
</div>

</body>
</html>