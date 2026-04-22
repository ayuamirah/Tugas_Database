<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id          = $_SESSION['user']['id'];
$name        = trim($_POST['name']);
$email       = trim($_POST['email']);
$bio         = trim($_POST['bio']);
$password    = $_POST['password'];
$removePhoto = isset($_POST['remove_photo']) ? 1 : 0;

// Ambil data user lama menggunakan fetch()
$stmtOld = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmtOld->execute([':id' => $id]);
$oldUser = $stmtOld->fetch(PDO::FETCH_ASSOC);

if (!$oldUser) {
    $_SESSION['error'] = "User tidak ditemukan.";
    header("Location: edit_profile.php");
    exit;
}

// Cek email duplikat (kecuali milik sendiri)
$checkEmail = $db->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
$checkEmail->execute([':email' => $email, ':id' => $id]);
if ($checkEmail->fetch()) {
    $_SESSION['error'] = "Email sudah digunakan oleh user lain.";
    header("Location: edit_profile.php");
    exit;
}

// Proses foto profil
$photoPath = $oldUser['photo'];

if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// Hapus foto jika checkbox hapus dicentang
if ($removePhoto) {
    if (!empty($photoPath) && file_exists($photoPath)) {
        unlink($photoPath);
    }
    $photoPath = null;
}

// Upload foto baru jika ada
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $fileType     = mime_content_type($_FILES['photo']['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        $_SESSION['error'] = "Format foto harus JPG, PNG, atau WEBP.";
        header("Location: edit_profile.php");
        exit;
    }

    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        $_SESSION['error'] = "Ukuran foto maksimal 2MB.";
        header("Location: edit_profile.php");
        exit;
    }

    $ext         = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $newFileName = 'uploads/' . uniqid('photo_', true) . '.' . strtolower($ext);

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $newFileName)) {
        // Hapus foto lama jika ada
        if (!empty($oldUser['photo']) && file_exists($oldUser['photo'])) {
            unlink($oldUser['photo']);
        }
        $photoPath = $newFileName;
    } else {
        $_SESSION['error'] = "Gagal mengupload foto.";
        header("Location: edit_profile.php");
        exit;
    }
}

// Update data user di database
if (!empty($password)) {
    // Jika password diubah, enkripsi dulu
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET name=:name, email=:email, password=:password, bio=:bio, photo=:photo WHERE id=:id");
    $stmt->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => $hashedPassword,
        ':bio'      => $bio,
        ':photo'    => $photoPath,
        ':id'       => $id
    ]);
} else {
    // Password tidak diubah
    $stmt = $db->prepare("UPDATE users SET name=:name, email=:email, bio=:bio, photo=:photo WHERE id=:id");
    $stmt->execute([
        ':name'  => $name,
        ':email' => $email,
        ':bio'   => $bio,
        ':photo' => $photoPath,
        ':id'    => $id
    ]);
}

// Refresh session dengan data terbaru
$stmtUser = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmtUser->execute([':id' => $id]);
$_SESSION['user'] = $stmtUser->fetch(PDO::FETCH_ASSOC);

$_SESSION['success'] = "Profil berhasil diperbarui.";
header("Location: profile.php");
exit;
