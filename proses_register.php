<?php
session_start();
include 'koneksi.php';

// Pastikan request dari POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$bio      = trim($_POST['bio'] ?? '');

// Validasi field wajib
if (empty($name) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Nama, email, dan password wajib diisi.";
    header("Location: register.php");
    exit;
}

// Validasi panjang password
if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal 6 karakter.";
    header("Location: register.php");
    exit;
}

// Cek apakah email sudah terdaftar
$check = $db->prepare("SELECT id FROM users WHERE email = :email");
$check->execute([':email' => $email]);

if ($check->fetch()) {
    $_SESSION['error'] = "Email sudah terdaftar. Gunakan email lain.";
    header("Location: register.php");
    exit;
}

// Enkripsi password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Simpan user baru ke database
$stmt = $db->prepare("INSERT INTO users (name, email, password, bio) VALUES (:name, :email, :password, :bio)");
$stmt->execute([
    ':name'     => $name,
    ':email'    => $email,
    ':password' => $hashedPassword,
    ':bio'      => $bio
]);

$_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
header("Location: login.php");
exit;
