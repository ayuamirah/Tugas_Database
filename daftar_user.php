<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data user menggunakan fetchAll()
$rows        = $db->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
$totalUser   = count($rows);
$userLogin   = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
</head>
<body>
<div class="dashboard-wrapper">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="navbar-logo">group</div>
            <span class="navbar-title">Daftar User</span>
        </div>
        <div class="navbar-right">
            <div class="navbar-user">
                Halo, <strong><?= htmlspecialchars($userLogin['name']) ?></strong>
            </div>
            <a href="profile.php" class="nav-btn nav-btn-outline">← Profil Saya</a>
            <a href="logout.php" class="nav-btn nav-btn-danger">Keluar</a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="dashboard-content">

        <div class="page-topbar">
            <div>
                <h2>Semua Pengguna</h2>
                <p>Data seluruh user yang terdaftar di sistem</p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-card-number"><?= $totalUser ?></div>
                <div class="summary-card-label">Total Pengguna</div>
            </div>
            <div class="summary-card">
                <div class="summary-card-number"><?= $userLogin['id'] ?></div>
                <div class="summary-card-label">ID Kamu</div>
            </div>
            <div class="summary-card">
                <div class="summary-card-number"><?= $totalUser > 0 ? $rows[0]['id'] : '-' ?></div>
                <div class="summary-card-label">User Pertama</div>
            </div>
        </div>

        <!-- Tabel User -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Biografi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><span class="badge">#<?= htmlspecialchars($row['id']) ?></span></td>
                        <td>
                            <?= htmlspecialchars($row['name']) ?>
                            <?php if ($row['id'] == $userLogin['id']): ?>
                                <span class="badge badge-gold" style="margin-left:6px;">Kamu</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['bio'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
</body>
</html>
