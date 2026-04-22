<?php
session_start();
include 'koneksi.php';

$email    = trim($_POST['email']);
$password = $_POST['password'];

// Ambil satu data user berdasarkan email menggunakan fetch()
$stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifikasi password dengan password_verify()
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;
    header("Location: profile.php");
    exit;
} else {
    $_SESSION['error'] = "Email atau password salah.";
    header("Location: login.php");
    exit;
}
