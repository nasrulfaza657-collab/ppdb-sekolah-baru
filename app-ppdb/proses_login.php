<?php
require_once 'auth_helper.php';
require_once 'koneksi.php';
mulaiSesi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    $_SESSION['auth_error'] = 'Sesi login tidak valid. Silakan coba lagi.';
    header('Location: login.php');
    exit;
}

$nisnInput = $_POST['nisn'] ?? '';
$nisn = is_string($nisnInput) ? trim($nisnInput) : '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if (!preg_match('/^\d{10}$/', $nisn) || !in_array($role, ['siswa', 'admin'], true) || !is_string($password)) {
    $_SESSION['auth_error'] = 'NISN, kata sandi, atau role tidak sesuai.';
    header('Location: login.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT nisn, password_hash, role FROM akun WHERE nisn = :nisn LIMIT 1');
    $stmt->execute([':nisn' => $nisn]);
    $akun = $stmt->fetch();

    if (!$akun || !password_verify($password, $akun['password_hash']) || !hash_equals($akun['role'], $role)) {
        $_SESSION['auth_error'] = 'NISN, kata sandi, atau role tidak cocok.';
        header('Location: login.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['akun'] = ['nisn' => $akun['nisn'], 'role' => $akun['role']];
    header('Location: dashboard.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['auth_error'] = 'Login belum dapat diproses. Pastikan database dan tabel akun sudah disiapkan.';
    header('Location: login.php');
    exit;
}
?>
