<?php
// hasil.php
session_start();
$data = $_SESSION['pendaftaran'] ?? null;
$namaJurusan = [
    'DKV' => 'Desain Komunikasi Visual',
    'RPL' => 'Rekayasa Perangkat Lunak',
    'TAB' => 'Teknik Alat Berat',
    'TBKR' => 'Teknik Bodi Kendaraan Ringan',
    'TKR' => 'Teknik Kendaraan Ringan',
    'TKJ' => 'Teknik Komputer dan Jaringan',
    'TP' => 'Teknik Pemesinan',
    'TPL' => 'Teknik Pengelasan',
    'TSM' => 'Teknik Sepeda Motor',
];
if (!$data) {
    header('Location: form_pendaftaran.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran - SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/logo-smk-pgri-2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo" style="width:38px;height:38px;object-fit:contain;background:#fff;border-radius:9px;padding:2px">SMK PGRI 2 Ponorogo</a>
    </div>
</nav>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h3 class="text-success mb-3">Pendaftaran Berhasil!</h3>
                    <p>Data telah tersimpan permanen di database.</p>
                    <hr>
                    <p><b>Nama Lengkap:</b> <?php echo htmlspecialchars($data['nama_lengkap']); ?></p>
                    <p><b>NISN:</b> <?php echo htmlspecialchars($data['nisn']); ?></p>
                    <p><b>Jurusan:</b> <?php echo htmlspecialchars($namaJurusan[$data['jurusan']] ?? $data['jurusan'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php if (empty($_SESSION['akun'])): ?>
                        <p class="text-muted small">Buat akun dengan NISN dan tanggal lahir untuk memantau pendaftaran.</p>
                        <a href="daftar_akun.php" class="btn btn-success mt-2">Buat Akun Siswa</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-success mt-2">Lihat Dashboard</a>
                    <?php endif; ?>
                    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php unset($_SESSION['pendaftaran']); ?>
