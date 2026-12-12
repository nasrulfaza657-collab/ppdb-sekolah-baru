<?php
// proses_pendaftaran.php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_pendaftaran.php');
    exit;
}

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$nisn = trim($_POST['nisn'] ?? '');
$tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$asal_sekolah = trim($_POST['asal_sekolah'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

if ($nama_lengkap === '' || $nisn === '' || $tempat_lahir === '' || $tanggal_lahir === '' ||
    $jenis_kelamin === '' || $alamat === '' || $asal_sekolah === '' || $no_hp === '' || $jurusan === '') {
    echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
    exit;
}
if (!preg_match('/^\d{10}$/', $nisn)) {
    echo "<script>alert('NISN harus 10 digit angka!'); window.history.back();</script>";
    exit;
}
if (!in_array($jurusan, ['DKV', 'RPL', 'TAB', 'TBKR', 'TKR', 'TKJ', 'TP', 'TPL', 'TSM'], true)) {
    echo "<script>alert('Jurusan tidak valid!'); window.history.back();</script>";
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (:nama, :nisn, :tempat, :tgl, :jk, :alamat, :asal, :hp, :jurusan)");
    $stmt->execute([
        ':nama' => $nama_lengkap,
        ':nisn' => $nisn,
        ':tempat' => $tempat_lahir,
        ':tgl' => $tanggal_lahir,
        ':jk' => $jenis_kelamin,
        ':alamat' => $alamat,
        ':asal' => $asal_sekolah,
        ':hp' => $no_hp,
        ':jurusan' => $jurusan,
    ]);

    session_start();
    $_SESSION['pendaftaran'] = [
        'nama_lengkap' => $nama_lengkap,
        'nisn' => $nisn,
        'jurusan' => $jurusan,
    ];
    header('Location: hasil.php');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "<script>alert('NISN sudah terdaftar! Gunakan NISN lain.'); window.history.back();</script>";
    } else {
        echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
    }
    exit;
}
?>
