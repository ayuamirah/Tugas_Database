<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];

// Ambil satu data user menggunakan fetch()
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$initial   = strtoupper(substr($user['name'], 0, 1));
$photoPath = !empty($user['photo']) ? $user['photo'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
</head>
<body>
<div class="dashboard-wrapper">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="navbar-logo">edit</div>
            <span class="navbar-title">Edit Profil</span>
        </div>
        <div class="navbar-right">
            <a href="profile.php" class="nav-btn nav-btn-outline">← Kembali</a>
            <a href="logout.php" class="nav-btn nav-btn-danger">Keluar</a>
        </div>
    </nav>

    <div class="dashboard-content">
        <div class="edit-card">
            <div class="edit-header">
                <div class="edit-icon">manage_accounts</div>
                <h2>Edit Profil</h2>
                <p>Perbarui informasi akun kamu</p>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">✓ <?= htmlspecialchars($_SESSION['success']) ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">⚠ <?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                <!-- Avatar Preview -->
                <div class="avatar-preview-wrap">
                    <?php if ($photoPath && file_exists($photoPath)): ?>
                        <img src="<?= htmlspecialchars($photoPath) ?>" alt="Preview" id="avatarPreview" class="avatar-preview">
                        <div id="avatarInitial" class="avatar-preview" style="display:none;"><?= htmlspecialchars($initial) ?></div>
                    <?php else: ?>
                        <div id="avatarInitial" class="avatar-preview"><?= htmlspecialchars($initial) ?></div>
                        <img src="" alt="Preview" id="avatarPreview" class="avatar-preview" style="display:none; object-fit:cover;">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Foto Profil</label>
                    <input type="file" name="photo" id="photoInput" accept="image/*">
                    <small class="help-text">Format: JPG, PNG, WEBP. Maks 2MB. Kosongkan jika tidak ingin mengganti.</small>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remove_photo" id="removePhoto" value="1">
                        Hapus foto dan kembali ke avatar inisial
                    </label>
                </div>

                <div class="divider"></div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" id="nameInput" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Password Baru <span style="color:#C9A96E; font-weight:400; text-transform:none;">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" placeholder="Password baru">
                </div>
                <div class="form-group">
                    <label>Biografi</label>
                    <textarea name="bio"><?= htmlspecialchars($user['bio']) ?></textarea>
                </div>

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>

            <p class="link-text"><a href="profile.php">← Kembali ke Profil</a></p>
        </div>
    </div>
</div>

<script>
    const photoInput    = document.getElementById('photoInput');
    const removePhoto   = document.getElementById('removePhoto');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarInitial = document.getElementById('avatarInitial');
    const nameInput     = document.getElementById('nameInput');

    function updateInitial() {
        const val = nameInput.value.trim();
        avatarInitial.textContent = val ? val.charAt(0).toUpperCase() : '?';
    }

    nameInput.addEventListener('input', updateInitial);

    photoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                avatarPreview.src = e.target.result;
                avatarPreview.style.display = 'flex';
                avatarInitial.style.display = 'none';
                removePhoto.checked = false;
            };
            reader.readAsDataURL(file);
        }
    });

    removePhoto.addEventListener('change', function () {
        if (this.checked) {
            photoInput.value = '';
            avatarPreview.src = '';
            avatarPreview.style.display = 'none';
            avatarInitial.style.display = 'flex';
        }
    });

    updateInitial();
</script>
</body>
</html>
