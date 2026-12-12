<?php
require_once 'auth_helper.php';
require_once 'koneksi.php';
perluLogin();

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$akunAktif = $_SESSION['akun'];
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

if ($akunAktif['role'] === 'admin') {
    $stmt = $pdo->query('SELECT nama_lengkap, nisn, asal_sekolah, jurusan, tanggal_daftar FROM pendaftaran ORDER BY tanggal_daftar DESC');
    $daftarPendaftar = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
    $stmt->execute([':nisn' => $akunAktif['nisn']]);
    $dataSiswa = $stmt->fetch() ?: null;
}

$persenLengkap = 0;
if ($akunAktif['role'] === 'siswa' && $dataSiswa) {
    $kolomWajib = ['nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'asal_sekolah', 'no_hp', 'jurusan'];
    $terisi = count(array_filter($kolomWajib, function ($kolom) use ($dataSiswa) {
        return isset($dataSiswa[$kolom]) && trim((string) $dataSiswa[$kolom]) !== '';
    }));
    $persenLengkap = (int) round(($terisi / count($kolomWajib)) * 100);
}
$csrf = tokenCsrf();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard <?php echo $akunAktif['role'] === 'admin' ? 'Admin' : 'Siswa'; ?> | PPDB SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/logo-smk-pgri-2.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .school-mark{background:#fff;padding:2px;overflow:hidden}.school-mark img{width:100%;height:100%;object-fit:contain}
        *{box-sizing:border-box}body{margin:0;background:#f5f7fb;color:#17243a;font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}.student-app{min-height:100vh;display:flex}.sidebar{position:fixed;inset:0 auto 0 0;width:260px;background:#111a2d;color:#cfdae9;display:flex;flex-direction:column;z-index:5}.side-brand{height:79px;padding:16px 20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid #ffffff12}.school-mark{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:#c8f169;color:#183e34;font-size:19px}.side-brand strong{display:block;color:#fff;font:800 14px Manrope,sans-serif}.side-brand small{display:block;margin-top:3px;color:#91a0b7;font-size:10px}.side-nav{padding:14px 10px;display:flex;flex-direction:column;gap:4px}.nav-label{padding:15px 9px 5px;color:#74839c;font-size:9px;font-weight:800;letter-spacing:1.1px;text-transform:uppercase}.side-link{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:10px;color:#9eabc0;font-size:12px;font-weight:700;transition:background .2s,color .2s}.side-link i{width:17px;text-align:center;font-size:15px}.side-link:hover,.side-link.active{background:#5146e8;color:#fff;box-shadow:0 6px 15px #5146e83d}.side-bottom{margin-top:auto;padding:14px 18px;border-top:1px solid #ffffff14}.side-bottom form{margin:0}.logout-link{width:100%;border:0;background:#fff;color:#243148;border-radius:9px;padding:10px;font:800 11px 'DM Sans',sans-serif;cursor:pointer}.main-area{min-width:0;flex:1;margin-left:260px}.topbar{height:79px;background:#fff;border-bottom:1px solid #e8edf4;display:flex;justify-content:space-between;align-items:center;padding:0 28px}.crumb{color:#687b98;font-size:12px}.crumb strong{color:#27344a}.profile{display:flex;align-items:center;gap:10px;text-align:right}.avatar{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#5146e8;font-weight:800;font-size:13px}.profile strong{display:block;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:11px}.profile small{display:block;color:#7f8da2;font-size:10px;margin-top:2px}.content{width:min(1200px,calc(100% - 48px));margin:26px auto 50px}.welcome{position:relative;overflow:hidden;min-height:200px;border-radius:22px;background:linear-gradient(112deg,#5146eb,#322c8d);color:#fff;padding:38px 40px;display:flex;align-items:center;justify-content:space-between;gap:28px;box-shadow:0 15px 28px #3835a529}.welcome:after{content:'';position:absolute;width:290px;height:290px;border:1px solid #ffffff16;border-radius:50%;right:5%;top:-120px;box-shadow:0 0 0 22px #ffffff08,0 0 0 48px #ffffff06}.welcome-copy{position:relative;z-index:1}.welcome-label{font-size:10px;text-transform:uppercase;letter-spacing:1.2px;color:#c3c9ff;font-weight:800}.welcome h1{font:800 clamp(24px,3vw,34px)/1.2 Manrope,sans-serif;letter-spacing:-1px;margin:9px 0 9px}.welcome p{margin:0;color:#e1e2ff;font-size:12px}.welcome p strong{color:#fff}.progress-box{position:relative;z-index:1;text-align:center;min-width:150px}.progress-ring{--progress:0;width:88px;height:88px;margin:0 auto 9px;border-radius:50%;background:conic-gradient(#fff var(--progress)%,#ffffff30 0);display:grid;place-items:center;position:relative}.progress-ring:before{content:'';position:absolute;inset:7px;border-radius:50%;background:#4039a8}.progress-ring strong{position:relative;font:800 20px Manrope,sans-serif}.progress-box span{font-size:11px;font-weight:700}.steps{margin:22px 0;background:#fff;border:1px solid #e5ebf3;border-radius:16px;padding:19px 22px;display:grid;grid-template-columns:repeat(4,1fr);box-shadow:0 4px 8px #13243a08}.step{min-width:0;display:flex;align-items:center;gap:10px;position:relative}.step:not(:last-child):after{content:'';height:1px;background:#dce4ef;position:absolute;left:52px;right:11px;top:18px}.step-number{flex:none;width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:#f7f9fc;border:2px solid #dce5f1;color:#93a2b7;font-size:12px;font-weight:800;position:relative;z-index:1}.step.complete .step-number{background:#e7f6ec;border-color:#a8d9b5;color:#268349}.step-label{min-width:0;position:relative;z-index:1;background:#fff;padding-right:7px}.step-label strong{display:block;color:#26354d;font-size:11px;white-space:nowrap}.step-label small{display:block;color:#8290a4;font-size:9px;margin-top:4px}.section-title{font:800 17px Manrope,sans-serif;margin:24px 0 11px;display:flex;align-items:center;gap:9px}.section-title i{color:#5146e8}.status-card{background:#fff;border:1px solid #e5ebf3;border-left:4px solid #d2dbea;border-radius:13px;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:15px}.status-card strong{font-size:12px}.status-card p{display:flex;align-items:center;gap:8px;color:#6f7f97;font-size:11px;margin:9px 0 0}.status-pill{flex:none;border-radius:20px;background:#fff2cc;color:#9c6900;padding:7px 11px;font-size:9px;font-weight:800;text-transform:uppercase}.status-pill.done{background:#e5f6e9;color:#277c44}.action-card{margin:18px 0;background:linear-gradient(110deg,#fff,#f9faff);border:1px solid #cfd5ff;border-radius:16px;padding:22px;display:flex;align-items:center;gap:17px;box-shadow:0 10px 24px #5146e80c}.action-icon{width:54px;height:54px;flex:none;border-radius:15px;display:grid;place-items:center;background:#edf0ff;color:#5146e8;font-size:21px}.action-card h2{font:800 16px Manrope,sans-serif;margin:0 0 5px}.action-card p{color:#677996;font-size:11px;margin:0 0 12px;line-height:1.6}.action-button{display:inline-flex;align-items:center;gap:8px;border-radius:10px;padding:10px 15px;background:#5146e8;color:#fff;font-size:11px;font-weight:800;box-shadow:0 5px 12px #5146e833}.summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:17px}.summary-card{background:#fff;border:1px solid #e1e8f1;border-radius:15px;padding:19px;min-height:145px}.summary-card h3{display:flex;align-items:center;gap:9px;font:800 15px Manrope,sans-serif;margin:0 0 13px;padding-bottom:12px;border-bottom:1px solid #eef1f6}.summary-card h3 i{color:#6254ec}.summary-card strong{font-size:12px;color:#536986;line-height:1.5}.summary-card p{color:#8190a5;font-size:10px;line-height:1.6;margin:8px 0 0}.summary-card a{display:inline-block;color:#5146e8;font-size:10px;font-weight:800;margin-top:9px}.data-panel{margin-top:18px;background:#fff;border:1px solid #e1e8f1;border-radius:15px;padding:20px}.data-panel h2{font:800 15px Manrope,sans-serif;margin:0 0 15px}.details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.detail{padding:12px;background:#f8f9fc;border-radius:10px}.detail span{display:block;color:#7889a1;font-size:9px;margin-bottom:5px}.detail strong{font-size:11px;overflow-wrap:anywhere}.admin-content{width:min(1050px,calc(100% - 48px));margin:34px auto}.admin-card{background:#fff;border:1px solid #e1e8f1;border-radius:16px;padding:22px;overflow:auto}.admin-card h1{font:800 23px Manrope,sans-serif}.admin-card table{border-collapse:collapse;width:100%;min-width:620px;font-size:12px}.admin-card th,.admin-card td{text-align:left;padding:12px;border-bottom:1px solid #e9edf3}.admin-card th{color:#66758c;background:#f7f9fc;font-size:10px;text-transform:uppercase}.admin-card td{color:#35445b}
        .school-mark{background:#fff;padding:2px;overflow:hidden}.school-mark img{width:100%;height:100%;object-fit:contain}
        @media(max-width:1050px){.sidebar{width:220px}.main-area{margin-left:220px}.content{width:calc(100% - 36px)}.step{gap:7px}.step-label strong{font-size:10px}.step:not(:last-child):after{left:44px}}
        @media(max-width:760px){.student-app{display:block}.sidebar{position:relative;width:auto;height:auto;inset:auto}.side-brand{height:64px}.side-nav{display:flex;flex-direction:row;overflow-x:auto;padding:8px 10px;gap:6px}.nav-label{display:none}.side-link{flex:none;padding:9px 11px}.side-bottom{display:block;padding:0 12px 9px;border:0}.logout-link{max-width:150px}.main-area{margin:0}.topbar{height:62px;padding:0 16px}.content{width:calc(100% - 28px);margin:18px auto 34px}.welcome{padding:27px 24px;min-height:175px}.welcome h1{font-size:26px}.steps{grid-template-columns:repeat(2,1fr);gap:16px}.step:not(:last-child):after{display:none}.summary-grid{grid-template-columns:1fr}.summary-card{min-height:0}.admin-content{width:calc(100% - 28px)}}
        @media(max-width:480px){.welcome{align-items:flex-start;padding:22px;gap:10px}.welcome h1{font-size:22px}.welcome p{font-size:10px}.progress-box{min-width:85px}.progress-ring{width:68px;height:68px}.progress-ring strong{font-size:16px}.progress-box span{font-size:9px}.steps{padding:15px;gap:14px 8px}.step-number{width:31px;height:31px}.step-label strong{font-size:9px}.step-label small{font-size:8px}.step:not(:last-child):after{left:39px}.status-card{align-items:flex-start;padding:15px}.status-card strong{font-size:11px}.status-pill{font-size:8px}.action-card{align-items:flex-start;padding:17px;gap:12px}.action-icon{width:42px;height:42px}.action-card h2{font-size:14px}.details{grid-template-columns:1fr}.profile strong{max-width:125px}.crumb{font-size:10px}}
    </style>
</head>
<body>
<?php if ($akunAktif['role'] === 'admin'): ?>
    <div class="student-app">
        <aside class="sidebar"><div class="side-brand"><span class="school-mark"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></span><div><strong>SPMB</strong><small>SMK PGRI 2 Ponorogo</small></div></div><nav class="side-nav"><a class="side-link active" href="dashboard.php"><i class="bi bi-grid-fill"></i> Dashboard</a><a class="side-link" href="index.php"><i class="bi bi-house"></i> Lihat situs</a></nav><div class="side-bottom"><form action="logout.php" method="POST"><input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>"><button class="logout-link" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button></form></div></aside>
        <div class="main-area"><header class="topbar"><div class="crumb">Dashboard <i class="bi bi-chevron-right"></i> <strong>Admin</strong></div><div class="profile"><span class="avatar">A</span><div><strong>ADMIN</strong><small><?php echo h($akunAktif['nisn']); ?></small></div></div></header><main class="admin-content"><section class="admin-card"><h1>Data Pendaftar</h1><?php if (!$daftarPendaftar): ?><p>Belum ada pendaftar.</p><?php else: ?><table><thead><tr><th>Nama</th><th>NISN</th><th>Asal sekolah</th><th>Jurusan</th><th>Tanggal daftar</th></tr></thead><tbody><?php foreach ($daftarPendaftar as $pendaftar): ?><tr><td><?php echo h($pendaftar['nama_lengkap']); ?></td><td><?php echo h($pendaftar['nisn']); ?></td><td><?php echo h($pendaftar['asal_sekolah']); ?></td><td><?php echo h($namaJurusan[$pendaftar['jurusan']] ?? $pendaftar['jurusan']); ?></td><td><?php echo h($pendaftar['tanggal_daftar']); ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section></main></div>
    </div>
<?php else: ?>
    <div class="student-app">
        <aside class="sidebar">
            <div class="side-brand"><span class="school-mark"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></span><div><strong>SPMB</strong><small>SMK PGRI 2 Ponorogo</small></div></div>
            <nav class="side-nav" aria-label="Navigasi siswa">
                <a class="side-link active" href="dashboard.php"><i class="bi bi-house-door-fill"></i> Beranda</a>
                <span class="nav-label">Pendaftaran</span>
                <a class="side-link" href="<?php echo $dataSiswa ? '#data' : 'form_pendaftaran.php'; ?>"><i class="bi bi-file-earmark-text-fill"></i> Formulir Pendaftaran</a>
                <a class="side-link" href="index.php#jurusan"><i class="bi bi-mortarboard-fill"></i> Pilihan Jurusan</a>
                <a class="side-link" href="index.php#biaya"><i class="bi bi-wallet2"></i> Biaya Pendaftaran</a>
                <a class="side-link" href="index.php#brosur"><i class="bi bi-images"></i> Brosur PPDB</a>
            </nav>
            <div class="side-bottom"><form action="logout.php" method="POST"><input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>"><button class="logout-link" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button></form></div>
        </aside>
        <div class="main-area">
            <header class="topbar"><div class="crumb">Dashboard <i class="bi bi-chevron-right"></i> <strong>Beranda</strong></div><div class="profile"><span class="avatar"><?php echo h(strtoupper(substr($dataSiswa['nama_lengkap'] ?? 'S', 0, 1))); ?></span><div><strong><?php echo h($dataSiswa['nama_lengkap'] ?? 'SISWA'); ?></strong><small><?php echo h($akunAktif['nisn']); ?></small></div></div></header>
            <main class="content">
                <section class="welcome"><div class="welcome-copy"><span class="welcome-label">Portal siswa · PPDB 2026/2027</span><h1>Selamat datang, <?php echo h($dataSiswa['nama_lengkap'] ?? 'Calon Siswa'); ?>! 👋</h1><?php if ($dataSiswa): ?><p>ID Pendaftaran: <strong><?php echo h($dataSiswa['id']); ?></strong></p><?php else: ?><p>Akunmu aktif. Lengkapi formulir pendaftaran untuk memulai.</p><?php endif; ?></div><div class="progress-box"><div class="progress-ring" style="--progress:<?php echo $persenLengkap; ?>"><strong><?php echo $persenLengkap; ?>%</strong></div><span>Kelengkapan Data</span></div></section>

                <section class="steps" aria-label="Tahapan pendaftaran">
                    <div class="step <?php echo $dataSiswa ? 'complete' : ''; ?>"><span class="step-number"><?php echo $dataSiswa ? '<i class="bi bi-check-lg"></i>' : '1'; ?></span><span class="step-label"><strong>Formulir Pendaftaran</strong><small><?php echo $dataSiswa ? 'Data tersimpan' : 'Belum diisi'; ?></small></span></div>
                    <div class="step <?php echo $dataSiswa ? 'complete' : ''; ?>"><span class="step-number"><?php echo $dataSiswa ? '<i class="bi bi-check-lg"></i>' : '2'; ?></span><span class="step-label"><strong>Pilihan Jurusan</strong><small><?php echo $dataSiswa ? 'Sudah dipilih' : 'Belum dipilih'; ?></small></span></div>
                    <div class="step"><span class="step-number">3</span><span class="step-label"><strong>Unggah Berkas</strong><small>Belum tersedia</small></span></div>
                    <div class="step"><span class="step-number">4</span><span class="step-label"><strong>Pembayaran</strong><small>Belum tersedia</small></span></div>
                </section>

                <h2 class="section-title"><i class="bi bi-clipboard2-check-fill"></i> Status Pendaftaran</h2>
                <section class="status-card"><div><strong><?php echo $dataSiswa ? 'Formulir Pendaftaran' : 'Formulir Pendaftaran'; ?></strong><p><i class="bi bi-calendar-check"></i> <?php echo $dataSiswa ? 'Data pendaftaran tersimpan pada ' . h($dataSiswa['tanggal_daftar']) : 'Formulir belum dikirim'; ?></p></div><span class="status-pill <?php echo $dataSiswa ? 'done' : ''; ?>"><?php echo $dataSiswa ? 'Data tersimpan' : 'Belum mendaftar'; ?></span></section>

                <section class="action-card"><span class="action-icon"><i class="bi bi-file-earmark-person-fill"></i></span><div><h2><?php echo $dataSiswa ? 'Periksa data pendaftaranmu' : 'Lengkapi formulir pendaftaran'; ?></h2><p><?php echo $dataSiswa ? 'Data siswa sudah tercatat. Untuk perubahan data, hubungi panitia PPDB sekolah.' : 'Isi data diri dan pilih program keahlian untuk menyimpan pendaftaran PPDB.'; ?></p><?php if ($dataSiswa): ?><a class="action-button" href="#data">Lihat ringkasan <i class="bi bi-arrow-right"></i></a><?php else: ?><a class="action-button" href="form_pendaftaran.php">Mulai isi formulir <i class="bi bi-arrow-right"></i></a><?php endif; ?></div></section>

                <section class="summary-grid" aria-label="Ringkasan siswa">
                    <article class="summary-card"><h3><i class="bi bi-mortarboard-fill"></i> Jurusan Pilihan</h3><strong><?php echo h($dataSiswa ? ($namaJurusan[$dataSiswa['jurusan']] ?? $dataSiswa['jurusan']) : 'Belum dipilih'); ?></strong><p><?php echo $dataSiswa ? 'Pilihan tersimpan pada formulir PPDB.' : 'Pilih dari program keahlian yang tersedia.'; ?></p><a href="index.php#jurusan">Lihat program keahlian <i class="bi bi-arrow-up-right"></i></a></article>
                    <article class="summary-card"><h3><i class="bi bi-signpost-split-fill"></i> Jalur Pendaftaran</h3><strong>Informasi jalur di sekolah</strong><p>Formulir saat ini belum menyimpan pilihan jalur pendaftaran.</p><a href="index.php#biaya">Lihat informasi biaya <i class="bi bi-arrow-up-right"></i></a></article>
                    <article class="summary-card"><h3><i class="bi bi-wallet-fill"></i> Status Pembayaran</h3><strong>Belum tercatat di portal</strong><p>Pembayaran belum dikelola melalui aplikasi ini. Hubungi panitia PPDB untuk informasi.</p></article>
                </section>

                <?php if ($dataSiswa): ?><section class="data-panel" id="data"><h2>Ringkasan Data Pendaftaran</h2><div class="details"><div class="detail"><span>Nama lengkap</span><strong><?php echo h($dataSiswa['nama_lengkap']); ?></strong></div><div class="detail"><span>NISN</span><strong><?php echo h($dataSiswa['nisn']); ?></strong></div><div class="detail"><span>Tempat, tanggal lahir</span><strong><?php echo h($dataSiswa['tempat_lahir']); ?>, <?php echo h($dataSiswa['tanggal_lahir']); ?></strong></div><div class="detail"><span>Jenis kelamin</span><strong><?php echo h($dataSiswa['jenis_kelamin']); ?></strong></div><div class="detail"><span>Asal sekolah</span><strong><?php echo h($dataSiswa['asal_sekolah']); ?></strong></div><div class="detail"><span>Nomor HP</span><strong><?php echo h($dataSiswa['no_hp']); ?></strong></div></div></section><?php endif; ?>
            </main>
        </div>
    </div>
<?php endif; ?>
</body>
</html>
