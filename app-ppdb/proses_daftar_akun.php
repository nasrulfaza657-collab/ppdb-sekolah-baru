<?php
require_once 'auth_helper.php';
require_once 'koneksi.php';
mulaiSesi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    $_SESSION['auth_error'] = 'Sesi formulir tidak valid. Silakan coba lagi.';
    header('Location: daftar_akun.php');
    exit;
}

$nisnInput = $_POST['nisn'] ?? '';
$tanggalLahirInput = $_POST['tanggal_lahir'] ?? '';
$nisn = is_string($nisnInput) ? trim($nisnInput) : '';
$tanggalLahir = is_string($tanggalLahirInput) ? trim($tanggalLahirInput) : '';
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

if (!preg_match('/^\d{10}$/', $nisn)) {
    $_SESSION['auth_error'] = 'NISN harus terdiri dari 10 digit angka.';
    header('Location: daftar_akun.php');
    exit;
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalLahir)) {
    $_SESSION['auth_error'] = 'Tanggal lahir wajib diisi.';
    header('Location: daftar_akun.php');
    exit;
}
if (!is_string($password) || !is_string($konfirmasi)) {
    $_SESSION['auth_error'] = 'Kata sandi tidak valid.';
    header('Location: daftar_akun.php');
    exit;
}
if (strlen($password) < 8) {
    $_SESSION['auth_error'] = 'Kata sandi minimal 8 karakter.';
    header('Location: daftar_akun.php');
    exit;
}
if (!hash_equals($password, $konfirmasi)) {
    $_SESSION['auth_error'] = 'Konfirmasi kata sandi belum sama.';
    header('Location: daftar_akun.php');
    exit;
}

try {
    $cekPendaftar = $pdo->prepare('SELECT tanggal_lahir FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
    $cekPendaftar->execute([':nisn' => $nisn]);
    $dataPendaftar = $cekPendaftar->fetch();
    if (!$dataPendaftar || !hash_equals((string) $dataPendaftar['tanggal_lahir'], $tanggalLahir)) {
        $_SESSION['auth_error'] = 'NISN atau tanggal lahir tidak cocok dengan data pendaftaran. Isi formulir PPDB terlebih dahulu atau periksa kembali datanya.';
        header('Location: daftar_akun.php');
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO akun (nisn, password_hash, role) VALUES (:nisn, :password_hash, :role)');
    $stmt->execute([
        ':nisn' => $nisn,
        ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ':role' => 'siswa',
    ]);

    session_regenerate_id(true);
    $_SESSION['akun'] = ['nisn' => $nisn, 'role' => 'siswa'];
    header('Location: dashboard.php');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['auth_error'] = 'NISN tersebut sudah memiliki akun. Silakan masuk.';
        header('Location: login.php');
        exit;
    }
    $_SESSION['auth_error'] = 'Akun belum dapat dibuat. Periksa koneksi database dan tabel akun.';
    header('Location: daftar_akun.php');
    exit;
}
?>
