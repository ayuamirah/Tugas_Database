<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user      = $_SESSION['user'];
$initial   = strtoupper(substr($user['name'], 0, 1));
$photoPath = !empty($user['photo']) ? $user['photo'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
</head>
<body>
<div class="dashboard-wrapper">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="navbar-logo">person</div>
            <span class="navbar-title">MyProfile</span>
        </div>
        <div class="navbar-right">
            <div class="navbar-user">
                Halo, <strong><?= htmlspecialchars($user['name']) ?></strong>
            </div>
            <a href="daftar_user.php" class="nav-btn nav-btn-outline">Daftar User</a>
            <a href="edit_profile.php" class="nav-btn nav-btn-outline">Edit Profil</a>
            <a href="logout.php" class="nav-btn nav-btn-danger">Keluar</a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="dashboard-content">

        <!-- Hero Profile -->
        <div class="profile-hero">
            <?php if ($photoPath && file_exists($photoPath)): ?>
                <img src="<?= htmlspecialchars($photoPath) ?>" alt="Foto Profil" class="profile-avatar-lg">
            <?php else: ?>
                <div class="profile-avatar-lg"><?= htmlspecialchars($initial) ?></div>
            <?php endif; ?>
            <div class="profile-hero-info">
                <div class="profile-hero-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="profile-hero-email"><?= htmlspecialchars($user['email']) ?></div>
                <span class="profile-hero-badge">ID #<?= htmlspecialchars($user['id']) ?></span>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-card-label">Nama Lengkap</div>
                <div class="info-card-value"><?= htmlspecialchars($user['name']) ?></div>
            </div>
            <div class="info-card">
                <div class="info-card-label">Alamat Email</div>
                <div class="info-card-value"><?= htmlspecialchars($user['email']) ?></div>
            </div>
            <div class="info-card info-card-bio">
                <div class="info-card-label">Biografi</div>
                <div class="info-card-value"><?= htmlspecialchars($user['bio'] ?: '-') ?></div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-row">
            <a href="daftar_user.php" class="btn-action btn-action-outline">👥 Daftar User</a>
            <a href="edit_profile.php" class="btn-action btn-action-primary">✏️ Edit Profil</a>
            <a href="logout.php" class="btn-action btn-action-danger">🚪 Keluar</a>
        </div>

    </div>
</div>
</body>
</html>
