<?php
// form_pendaftaran.php
require_once 'auth_helper.php';
mulaiSesi();
$nisnAkunAktif = $_SESSION['akun']['nisn'] ?? '';
$jurusanOptions = [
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
$jurusanTerpilih = $_GET['jurusan'] ?? '';
if (!array_key_exists($jurusanTerpilih, $jurusanOptions)) {
    $jurusanTerpilih = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/logo-smk-pgri-2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--green:#173d33;--green-light:#eaf2e8;--lime:#c9ef78;--ink:#1b2b25;--muted:#728078;--line:#e4eae2;--paper:#f5f7f2}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased}.topbar{height:74px;background:#122e27;color:#fff}.topbar-inner{width:min(1180px,calc(100% - 40px));height:100%;margin:auto;display:flex;align-items:center;justify-content:space-between}.brand{display:flex;align-items:center;gap:11px;color:#fff;text-decoration:none;font:800 14px Manrope,sans-serif}.brand img{width:44px;height:44px;object-fit:contain;background:#fff;border-radius:12px;padding:2px}.brand small{display:block;color:#a8bcb0;font:500 10px 'DM Sans',sans-serif;margin-top:3px}.back-link{font-size:12px;font-weight:700;color:#d5e3da;text-decoration:none}.back-link i{margin-right:6px}.page-wrap{width:min(1180px,calc(100% - 40px));margin:36px auto 60px}.page-heading{margin-bottom:23px}.page-kicker{display:inline-flex;align-items:center;gap:7px;color:#54815d;font-size:10px;font-weight:800;letter-spacing:1.3px;text-transform:uppercase}.page-heading h1{font:800 clamp(25px,3.1vw,35px)/1.17 Manrope,sans-serif;letter-spacing:-1px;margin:9px 0 7px}.page-heading p{color:var(--muted);font-size:13px;margin:0}.layout{display:grid;grid-template-columns:310px minmax(0,1fr);gap:21px;align-items:start}.welcome-card{position:sticky;top:20px;overflow:hidden;border-radius:22px;padding:27px 25px;background:linear-gradient(150deg,#173d33,#245346);color:white;box-shadow:0 18px 36px #173d331f}.welcome-card:after{content:'';position:absolute;width:230px;height:230px;border:1px solid #ffffff1c;border-radius:50%;right:-130px;top:-94px;box-shadow:0 0 0 18px #ffffff08,0 0 0 38px #ffffff06}.welcome-card>*{position:relative;z-index:1}.welcome-logo{width:56px;height:56px;background:#fff;border-radius:16px;padding:3px;margin-bottom:28px}.welcome-logo img{width:100%;height:100%;object-fit:contain}.welcome-card .eyebrow{color:var(--lime);font-size:9px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase}.welcome-card h2{font:800 24px/1.2 Manrope,sans-serif;letter-spacing:-.8px;margin:10px 0}.welcome-card>p{color:#c5d6cc;font-size:12px;line-height:1.75;margin:0}.checklist{list-style:none;padding:19px 0 0;margin:22px 0 0;border-top:1px solid #ffffff25;display:grid;gap:14px}.checklist li{display:flex;align-items:center;gap:11px;color:#e2ece5;font-size:11px}.checklist i{width:29px;height:29px;border-radius:9px;background:#ffffff17;color:var(--lime);display:grid;place-items:center;font-size:13px}.side-note{margin-top:19px;padding:12px;border-radius:12px;background:#ffffff10;color:#d4e2d9;font-size:10px;line-height:1.6}.side-note strong{color:var(--lime)}.form-card{background:#fff;border:1px solid #e6ebe4;border-radius:22px;overflow:hidden;box-shadow:0 16px 40px #2036280d}.form-card-head{padding:21px 25px;border-bottom:1px solid #edf0eb;display:flex;align-items:center;gap:13px}.head-icon{width:42px;height:42px;border-radius:13px;background:#edf3e8;color:#42734d;display:grid;place-items:center;font-size:19px}.form-card-head h2{font:800 16px Manrope,sans-serif;margin:0 0 4px}.form-card-head p{color:#7b877f;font-size:10px;margin:0}.required-note{margin-left:auto;color:#87938b;font-size:10px}.form-body{padding:23px 25px 25px}.field-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px 16px}.field{min-width:0}.field.full{grid-column:1/-1}.field label,.gender-label{display:block;font-size:11px;font-weight:800;color:#34473c;margin:0 0 7px}.field label .req{color:#d36f4d}.form-control,.form-select{width:100%;min-height:44px;border:1px solid #dfe6de!important;border-radius:10px!important;background:#fbfcfa!important;color:#27372d!important;padding:10px 12px!important;font:500 12px 'DM Sans',sans-serif!important;box-shadow:none!important;transition:border-color .18s,box-shadow .18s}.form-control::placeholder{color:#a2ada5}.form-control:focus,.form-select:focus{border-color:#83a985!important;box-shadow:0 0 0 3px #82a78420!important;background:#fff!important}.form-control[readonly]{background:#f0f4ed!important;color:#627267!important}.form-text{font-size:10px;color:#58805e;margin-top:6px}.form-text:empty{display:none}.gender-options{display:flex;gap:9px;flex-wrap:wrap}.gender-option{display:flex;align-items:center;gap:8px;min-height:42px;padding:0 13px;border:1px solid #dfe6de;border-radius:10px;background:#fbfcfa;color:#536258;font-size:11px;cursor:pointer}.gender-option input{accent-color:#285843}.gender-option:has(input:checked){border-color:#8caf86;background:#f0f6eb;color:#294d37}.submit-row{margin-top:20px;display:flex;align-items:center;justify-content:space-between;gap:15px}.submit-hint{color:#849087;font-size:10px;line-height:1.5}.submit-button{border:0;border-radius:11px;padding:13px 22px;background:#183e34;color:#fff;font:800 12px 'DM Sans',sans-serif;display:inline-flex;align-items:center;gap:9px;box-shadow:0 7px 16px #173d3321;cursor:pointer;transition:transform .2s,background .2s}.submit-button:hover{background:#255748;transform:translateY(-1px)}.modal-content{border:0!important;border-radius:18px!important;box-shadow:0 22px 70px #152b202b}.modal-header,.modal-footer{border-color:#edf0eb!important;padding:17px 20px!important}.modal-title{font:800 16px Manrope,sans-serif}.modal-body{padding:20px!important;color:#536258;font-size:12px}.modal-body p{margin:0 0 10px}.modal-body p:last-child{margin:0}.modal-footer .btn{border-radius:9px;font-size:11px;font-weight:700;padding:10px 14px}
        @media(max-width:900px){.layout{grid-template-columns:1fr}.welcome-card{position:relative;top:auto;display:grid;grid-template-columns:56px 1fr;column-gap:16px;align-items:center;padding:20px 22px}.welcome-logo{grid-row:span 2;margin:0}.welcome-card .eyebrow{align-self:end}.welcome-card h2{font-size:21px;margin:4px 0}.welcome-card>p,.checklist,.side-note{display:none}.page-wrap{margin-top:25px}}
        @media(max-width:600px){.topbar{height:65px}.topbar-inner,.page-wrap{width:calc(100% - 28px)}.brand{font-size:12px}.brand img{width:39px;height:39px}.back-link{font-size:10px}.page-wrap{margin:23px auto 35px}.page-heading{margin-bottom:17px}.page-heading h1{font-size:26px}.page-heading p{font-size:11px}.welcome-card{padding:15px 16px;grid-template-columns:45px 1fr;gap:4px 12px;border-radius:16px}.welcome-logo{width:45px;height:45px;grid-row:span 2}.welcome-card h2{font-size:17px}.form-card{border-radius:17px}.form-card-head{padding:17px}.form-body{padding:18px 16px}.field-grid{grid-template-columns:1fr;gap:13px}.field.full{grid-column:auto}.required-note{display:none}.submit-row{align-items:flex-start;flex-direction:column}.submit-button{width:100%;justify-content:center}.gender-option{flex:1}.modal-footer{flex-wrap:wrap}.modal-footer .btn{flex:1}}
        @media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important}}
    </style>
</head>
<body>
<header class="topbar"><div class="topbar-inner"><a class="brand" href="index.php"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"><span>SMK PGRI 2 Ponorogo<small>Portal Penerimaan Peserta Didik Baru</small></span></a><a class="back-link" href="index.php"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a></div></header>
<main class="page-wrap">
    <div class="page-heading"><span class="page-kicker"><i class="bi bi-stars"></i> PPDB Tahun Ajaran 2026/2027</span><h1>Mulai langkah barumu.</h1><p>Lengkapi data dengan teliti. Pastikan NISN dan tanggal lahir sudah benar.</p></div>
    <div class="layout">
        <aside class="welcome-card"><div class="welcome-logo"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></div><span class="eyebrow">Pendaftaran siswa baru</span><h2>Selamat datang!</h2><p>Isi formulir untuk mencatat data calon siswa dan menentukan program keahlian pilihanmu.</p><ul class="checklist"><li><i class="bi bi-person-vcard"></i> Siapkan NISN yang benar</li><li><i class="bi bi-journal-check"></i> Isi data sesuai dokumen</li><li><i class="bi bi-mortarboard"></i> Pilih jurusan sesuai minat</li></ul><div class="side-note"><strong>Periksa kembali sebelum mengirim.</strong><br>Data yang sudah tersimpan perlu diperbaiki melalui panitia PPDB.</div></aside>
        <section class="form-card" aria-labelledby="judulFormulir"><div class="form-card-head"><span class="head-icon"><i class="bi bi-clipboard2-plus"></i></span><div><h2 id="judulFormulir">Formulir Pendaftaran Peserta Didik Baru</h2><p>Isi semua kolom bertanda <span style="color:#d36f4d">*</span></p></div><span class="required-note">Semua data wajib diisi</span></div>
            <div class="form-body"><form id="formDaftar" action="proses_pendaftaran.php" method="POST" onsubmit="return validasiForm()">
                <div class="field-grid">
                    <div class="field"><label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label><input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" placeholder="Sesuai akta kelahiran" oninput="feedbackNama()" autocomplete="name" required><div id="feedbackNama" class="form-text"></div></div>
                    <div class="field"><label for="nisn">NISN (10 digit angka) <span class="req">*</span></label><input type="text" name="nisn" id="nisn" class="form-control" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="Masukkan 10 digit NISN" oninput="hanyaAngka(this)" value="<?php echo htmlspecialchars($nisnAkunAktif, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $nisnAkunAktif !== '' ? 'readonly' : ''; ?> required><?php if ($nisnAkunAktif !== ''): ?><div class="form-text">NISN ini terhubung dengan akunmu.</div><?php endif; ?></div>
                    <div class="field"><label for="tempat_lahir">Tempat Lahir <span class="req">*</span></label><input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" placeholder="Contoh: Ponorogo" required></div>
                    <div class="field"><label for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label><input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" autocomplete="bday" required></div>
                    <div class="field full"><span class="gender-label">Jenis Kelamin <span class="req">*</span></span><div class="gender-options"><label class="gender-option"><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label><label class="gender-option"><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label></div></div>
                    <div class="field full"><label for="alamat">Alamat Lengkap <span class="req">*</span></label><textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Nama jalan, desa/kelurahan, kecamatan, kabupaten" autocomplete="street-address" required></textarea></div>
                    <div class="field"><label for="asal_sekolah">Asal Sekolah <span class="req">*</span></label><input type="text" name="asal_sekolah" id="asal_sekolah" class="form-control" placeholder="Nama SMP atau MTs" required></div>
                    <div class="field"><label for="no_hp">Nomor HP <span class="req">*</span></label><input type="tel" name="no_hp" id="no_hp" class="form-control" inputmode="numeric" placeholder="Contoh: 081234567890" oninput="hanyaAngka(this)" autocomplete="tel" required></div>
                    <div class="field full"><label for="jurusan">Pilihan Jurusan <span class="req">*</span></label><select name="jurusan" id="jurusan" class="form-select" onchange="deteksiJurusan()" required><option value="">Pilih program keahlian</option><?php foreach ($jurusanOptions as $kode => $nama): ?><option value="<?php echo htmlspecialchars($kode, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $jurusanTerpilih === $kode ? 'selected' : ''; ?>><?php echo htmlspecialchars($kode . ' — ' . $nama, ENT_QUOTES, 'UTF-8'); ?></option><?php endforeach; ?></select><div id="infoJurusan" class="form-text"></div></div>
                </div>
                <div class="submit-row"><span class="submit-hint"><i class="bi bi-shield-check"></i> Pastikan data sesuai dokumen resmi.</span><button type="button" class="submit-button" onclick="tampilkanKonfirmasi()">Periksa &amp; Daftar <i class="bi bi-arrow-right"></i></button></div>
            </form></div>
        </section>
    </div>
</main>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="judulKonfirmasi" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulKonfirmasi"><i class="bi bi-clipboard-check me-2"></i>Periksa data pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="ringkasanData"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="perbaikiData()">Kembali mengedit</button>
                <button type="button" class="btn btn-success" onclick="kirimData()">Kirim pendaftaran <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function hanyaAngka(el) {
    el.value = el.value.replace(/[^0-9]/g, '');
}

function feedbackNama() {
    const v = document.getElementById('nama_lengkap').value;
    document.getElementById('feedbackNama').textContent = v.length > 0 ? 'Halo, ' + v : '';
}

function deteksiJurusan() {
    const j = document.getElementById('jurusan').value;
    const jurusan = {
        DKV: 'Desain Komunikasi Visual',
        RPL: 'Rekayasa Perangkat Lunak',
        TAB: 'Teknik Alat Berat',
        TBKR: 'Teknik Bodi Kendaraan Ringan',
        TKR: 'Teknik Kendaraan Ringan',
        TKJ: 'Teknik Komputer dan Jaringan',
        TP: 'Teknik Pemesinan',
        TPL: 'Teknik Pengelasan',
        TSM: 'Teknik Sepeda Motor'
    };
    const info = j && jurusan[j] ? 'Kamu memilih ' + jurusan[j] : '';
    document.getElementById('infoJurusan').textContent = info;
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
        return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[char];
    });
}

if (document.getElementById('jurusan').value) {
    deteksiJurusan();
}

function validasiForm() {
    const form = document.getElementById('formDaftar');
    const nama = form.nama_lengkap.value.trim();
    const nisn = form.nisn.value.trim();
    const tempat = form.tempat_lahir.value.trim();
    const tgl = form.tanggal_lahir.value;
    const jk = form.jenis_kelamin.value;
    const alamat = form.alamat.value.trim();
    const asal = form.asal_sekolah.value.trim();
    const hp = form.no_hp.value.trim();
    const jur = form.jurusan.value;

    if (!nama || !nisn || !tempat || !tgl || !jk || !alamat || !asal || !hp || !jur) {
        alert('Semua field wajib diisi!');
        return false;
    }
    if (!/^\d{10}$/.test(nisn)) {
        alert('NISN harus 10 digit angka!');
        return false;
    }
    return true;
}

function tampilkanKonfirmasi() {
    if (!validasiForm()) return;
    const form = document.getElementById('formDaftar');
    const nama = form.nama_lengkap.value;
    const nisn = form.nisn.value;
    const tempat = form.tempat_lahir.value;
    const tgl = form.tanggal_lahir.value;
    const jk = form.jenis_kelamin.value;
    const alamat = form.alamat.value;
    const asal = form.asal_sekolah.value;
    const hp = form.no_hp.value;
    const jur = form.jurusan.selectedOptions[0].textContent;
    document.getElementById('ringkasanData').innerHTML =
        '<p><b>Nama:</b> ' + escapeHtml(nama) + '</p>' +
        '<p><b>NISN:</b> ' + escapeHtml(nisn) + '</p>' +
        '<p><b>Tempat/Tgl Lahir:</b> ' + escapeHtml(tempat) + ', ' + escapeHtml(tgl) + '</p>' +
        '<p><b>Jenis Kelamin:</b> ' + escapeHtml(jk) + '</p>' +
        '<p><b>Alamat:</b> ' + escapeHtml(alamat) + '</p>' +
        '<p><b>Asal Sekolah:</b> ' + escapeHtml(asal) + '</p>' +
        '<p><b>No HP:</b> ' + escapeHtml(hp) + '</p>' +
        '<p><b>Jurusan:</b> ' + escapeHtml(jur) + '</p>';
    const modal = new bootstrap.Modal(document.getElementById('modalKonfirmasi'));
    modal.show();
}

function perbaikiData() {
    // modal ditutup, user bisa edit
}

function kirimData() {
    if (validasiForm()) {
        document.getElementById('formDaftar').submit();
    }
}
</script>
</body>
</html>
