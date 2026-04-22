<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
</head>
<body>
<div class="split-wrapper">

    <!-- Kiri: Dekoratif -->
    <div class="split-left">
        <div class="split-left-inner">
            <div class="split-logo">lock</div>
            <h1>Selamat Datang Kembali</h1>
            <p>Masuk ke akun kamu dan lanjutkan aktivitas seperti biasa.</p>
            <ul class="split-features">
                <li>Akses profil personalmu</li>
                <li>Lihat semua pengguna</li>
                <li>Edit data kapan saja</li>
                <li>Keluar dengan aman</li>
            </ul>
        </div>
    </div>

    <!-- Kanan: Form -->
    <div class="split-right">
        <div class="split-form-box">
            <div class="form-header">
                <h2>Masuk ke Akun</h2>
                <p>Gunakan email dan password yang terdaftar</p>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">✓ <?= htmlspecialchars($_SESSION['success']) ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">⚠ <?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password kamu" required>
                </div>
                <button type="submit" class="btn">Masuk</button>
            </form>

            <p class="link-text">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        </div>
    </div>

</div>
</body>
</html>
