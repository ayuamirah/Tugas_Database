<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
</head>
<body>
<div class="split-wrapper">

    <!-- Kiri: Dekoratif -->
    <div class="split-left">
        <div class="split-left-inner">
            <div class="split-logo">person_add</div>
            <h1>Bergabung Sekarang</h1>
            <p>Buat akun dan mulai kelola profilmu dengan mudah dan aman.</p>
            <ul class="split-features">
                <li>Profil lengkap dengan foto</li>
                <li>Data tersimpan dengan aman</li>
                <li>Edit kapan saja</li>
                <li>Lihat daftar pengguna</li>
            </ul>
        </div>
    </div>

    <!-- Kanan: Form -->
    <div class="split-right">
        <div class="split-form-box">
            <div class="form-header">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi data di bawah untuk mendaftar</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">⚠ <?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="proses_register.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama lengkap kamu" required>
                </div>
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Biografi</label>
                    <textarea name="bio" placeholder="Ceritakan sedikit tentang dirimu..."></textarea>
                </div>
                <button type="submit" class="btn">Daftar Sekarang</button>
            </form>

            <p class="link-text">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        </div>
    </div>

</div>
</body>
</html>
