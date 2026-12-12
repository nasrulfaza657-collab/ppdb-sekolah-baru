<?php
require_once 'auth_helper.php';
mulaiSesi();
if (!empty($_SESSION['akun'])) {
    header('Location: dashboard.php');
    exit;
}
$pesanError = $_SESSION['auth_error'] ?? '';
unset($_SESSION['auth_error']);
$csrf = tokenCsrf();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ec">
    <title>Login PPDB | SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/logo-smk-pgri-2.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--ink:#172722;--muted:#74817a;--green:#183e34;--green2:#245548;--lime:#c8ef78;--paper:#f5f3ec;--white:#fff;--line:#e8e9e1;--orange:#fa9874}
        .school-mark{border-radius:14px;background:#fff;padding:2px;overflow:hidden;transform:none}.school-mark img,.card-mark img{display:block;width:100%;height:100%;object-fit:contain}.card-mark{background:#fff;border:1px solid #e6e9e0;overflow:hidden}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:var(--paper);color:var(--ink);font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}.page{min-height:100vh;display:grid;grid-template-columns:1fr 1fr}.story{position:relative;overflow:hidden;min-height:100vh;background:var(--green);color:white;padding:38px clamp(30px,6.4vw,96px);display:flex;flex-direction:column;justify-content:center}.story:before{content:'';position:absolute;width:600px;height:600px;border:1px solid #ffffff20;border-radius:50%;right:-250px;top:-235px;box-shadow:0 0 0 48px #ffffff08,0 0 0 98px #ffffff06}.story:after{content:'';position:absolute;width:300px;height:300px;border:1px solid #ffffff20;border-radius:50%;left:-195px;bottom:-170px;box-shadow:0 0 0 35px #ffffff08}.story-grid{position:absolute;inset:0;opacity:.15;background-image:linear-gradient(#c8ef7820 1px,transparent 1px),linear-gradient(90deg,#c8ef7820 1px,transparent 1px);background-size:48px 48px;mask-image:linear-gradient(120deg,#000,transparent 72%)}.back{position:absolute;z-index:2;top:30px;left:clamp(30px,3vw,48px);font-size:13px;color:#d1dfd5;font-weight:700;display:flex;align-items:center;gap:9px}.back:hover{color:var(--lime)}.story-inner{position:relative;z-index:1;max-width:570px}.school{display:flex;align-items:center;gap:13px;margin-bottom:58px}.school-mark{width:53px;height:53px;border-radius:17px;background:var(--lime);color:var(--green);display:grid;place-items:center;font-size:25px;transform:rotate(-5deg)}.school-name{font:800 16px Manrope,sans-serif;letter-spacing:-.35px}.school-name small{display:block;color:#b4c9bc;font:500 11px 'DM Sans',sans-serif;letter-spacing:.1px;margin-top:4px}.story-kicker{font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:var(--lime);font-weight:800}.story h1{font:800 clamp(40px,5vw,66px)/1.04 Manrope,sans-serif;letter-spacing:-3px;margin:16px 0 18px}.story h1 span{color:var(--lime)}.story-copy{max-width:440px;color:#c0d0c6;font-size:15px;line-height:1.8;margin:0}.highlight{margin-top:35px;border-left:2px solid var(--lime);padding:6px 0 6px 15px;color:#d6e1d9;font-size:12px;line-height:1.65;max-width:390px}.highlight strong{color:white}.story-footer{position:absolute;z-index:1;left:clamp(30px,6.4vw,96px);bottom:30px;color:#93aa9d;font-size:11px}
        .form-side{display:grid;place-items:center;padding:40px 24px;position:relative}.form-side:before{content:'PPDB';position:absolute;right:5%;bottom:-43px;font:800 120px Manrope,sans-serif;letter-spacing:-9px;color:#183e3407;pointer-events:none}.login-card{width:min(100%,420px);position:relative;z-index:1;background:var(--white);border:1px solid #e9ebe4;border-radius:25px;padding:38px 38px 32px;box-shadow:0 22px 60px #182f2410}.card-mark{width:43px;height:43px;border-radius:14px;background:#eef4e7;color:#47724c;display:grid;place-items:center;font-size:19px;margin-bottom:22px}.login-card h2{font:800 27px Manrope,sans-serif;letter-spacing:-.9px;margin:0 0 7px}.intro{color:var(--muted);font-size:13px;margin:0 0 27px}.field{margin-bottom:17px}.field label{display:block;font-size:12px;font-weight:800;margin:0 0 8px}.input-wrap{position:relative}.input-wrap>i{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:15px;color:#8b9b91}.input-wrap input,.role-select{width:100%;height:49px;border:1px solid var(--line);border-radius:12px;background:#f7f8f4;color:var(--ink);font:500 13px 'DM Sans',sans-serif;padding:0 44px 0 42px;outline:none;transition:border-color .2s,box-shadow .2s}.role-select{padding:0 14px}.input-wrap input::placeholder{color:#a2ada6}.input-wrap input:focus,.role-select:focus{border-color:#81a978;box-shadow:0 0 0 4px #8fb57d20}.show-password{position:absolute;right:7px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:0;background:transparent;color:#829087;cursor:pointer;font-size:15px}.assist-row{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin:2px 0 20px;font-size:11px;color:#65736b}.assist-row a,.signup a{font-weight:800;color:#477651}.submit{height:50px;width:100%;border:0;border-radius:12px;background:var(--green);color:#fff;font:800 13px 'DM Sans',sans-serif;display:flex;justify-content:center;align-items:center;gap:9px;cursor:pointer;transition:transform .2s,background .2s}.submit:hover{background:var(--green2);transform:translateY(-1px)}.notice{display:flex;gap:10px;align-items:flex-start;background:#fff7e8;border:1px solid #f3e5c8;border-radius:12px;padding:12px;margin-top:16px;color:#806c45;font-size:11px;line-height:1.55}.notice i{font-size:15px;color:#bf9145}.notice strong{color:#66532e}.notice-error{background:#fff0ef;border-color:#f2d4d0;color:#98483f}.notice-error i{color:#b8564b}.signup{text-align:center;color:#738078;font-size:12px;margin:21px 0 0}.signup a{margin-left:3px}.divider{height:1px;background:var(--line);margin:24px 0 17px}.back-mobile{display:none}
        .school-mark{border-radius:14px;background:#fff;padding:2px;overflow:hidden;transform:none}.school-mark img,.card-mark img{display:block;width:100%;height:100%;object-fit:contain}.card-mark{background:#fff;border:1px solid #e6e9e0;overflow:hidden}
        @media(max-width:800px){.page{grid-template-columns:1fr}.story{min-height:auto;padding:75px 30px 35px}.story:before{width:400px;height:400px;right:-230px;top:-280px}.story:after{width:200px;height:200px}.story-inner{max-width:580px}.school{margin-bottom:30px}.story h1{font-size:48px}.story-copy{font-size:13px}.highlight{margin-top:20px}.story-footer{display:none}.form-side{padding:35px 20px 50px}.login-card{padding:30px 26px}.back{top:25px;left:27px}.form-side:before{font-size:80px;bottom:-20px}}
        @media(max-width:430px){.story{padding:72px 23px 30px}.story h1{font-size:42px;letter-spacing:-2px}.school-name{font-size:14px}.story-copy{font-size:12px}.form-side{padding:25px 15px 40px}.login-card{padding:27px 21px;border-radius:20px}.login-card h2{font-size:24px}.assist-row{font-size:10px}}
        @media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}
    </style>
</head>
<body>
<main class="page">
    <section class="story" aria-label="Informasi PPDB">
        <div class="story-grid"></div>
        <a class="back" href="index.php"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        <div class="story-inner">
            <div class="school"><span class="school-mark"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></span><span class="school-name">SMK PGRI 2 Ponorogo<small>PPDB Tahun Ajaran 2026/2027</small></span></div>
            <span class="story-kicker">Ruang calon siswa</span>
            <h1>Setiap langkah<br>punya <span>awal.</span></h1>
            <p class="story-copy">Kenali pilihan keahlianmu dan mulai perjalanan belajar yang sesuai dengan hal yang ingin kamu ciptakan.</p>
            <div class="highlight"><strong>Akun siswa</strong><br>Gunakan NISN dan kata sandi untuk mengakses portal. Role Admin hanya tersedia untuk akun yang disiapkan pengelola.</div>
        </div>
        <div class="story-footer">Jl. Soekarno-Hatta, Kertosari, Ponorogo</div>
    </section>
    <section class="form-side" aria-label="Form login">
        <div class="login-card">
            <div class="card-mark"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></div>
            <h2>Selamat datang.</h2>
            <p class="intro">Masuk ke portal calon siswa untuk melanjutkan.</p>
            <?php if ($pesanError !== ''): ?><div class="notice notice-error" role="alert"><i class="bi bi-exclamation-circle-fill"></i><span><?php echo htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8'); ?></span></div><?php endif; ?>
            <form id="loginForm" action="proses_login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="field"><label for="nisn">NISN</label><div class="input-wrap"><i class="bi bi-person-vcard"></i><input id="nisn" name="nisn" type="text" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="Masukkan 10 digit NISN" autocomplete="username" required></div></div>
                <div class="field"><label for="password">Kata sandi</label><div class="input-wrap"><i class="bi bi-lock"></i><input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required><button class="show-password" id="showPassword" type="button" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button></div></div>
                <div class="field"><label for="role">Masuk sebagai</label><select class="role-select" id="role" name="role" required><option value="siswa">Siswa</option><option value="admin">Admin</option></select></div>
                <div class="assist-row"><a href="daftar_akun.php">Belum punya akun siswa?</a></div>
                <button class="submit" type="submit"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
            </form>
            <div class="divider"></div>
            <p class="signup">Belum punya akun? <a href="daftar_akun.php">Daftar sebagai siswa <i class="bi bi-arrow-up-right"></i></a></p>
        </div>
    </section>
</main>
<script>
document.getElementById('showPassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const visible = password.type === 'password';
    password.type = visible ? 'text' : 'password';
    this.innerHTML = visible ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    this.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});
</script>
</body>
</html>
