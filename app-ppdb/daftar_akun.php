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
    <title>Daftar Akun Siswa | SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/logo-smk-pgri-2.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .mark{background:#fff;border:1px solid #e5e9e0;padding:2px;overflow:hidden}.mark img{width:100%;height:100%;object-fit:contain}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f5f3ec;color:#172722;font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:26px}.card{width:min(100%,480px);background:#fff;border:1px solid #e8e9e1;border-radius:24px;padding:36px;box-shadow:0 22px 60px #182f2410}.back{display:inline-flex;align-items:center;gap:8px;color:#587165;font-size:12px;font-weight:700;text-decoration:none;margin-bottom:24px}.mark{width:44px;height:44px;border-radius:14px;background:#eaf2df;color:#47724c;display:grid;place-items:center;font-size:20px;margin-bottom:19px}.eyebrow{font-size:10px;text-transform:uppercase;letter-spacing:1.3px;font-weight:800;color:#59815c}.card h1{font:800 28px Manrope,sans-serif;letter-spacing:-1px;margin:8px 0}.intro{font-size:13px;line-height:1.6;color:#74817a;margin:0 0 24px}.field{margin-bottom:17px}.field label{display:block;font-size:12px;font-weight:800;margin:0 0 8px}.field input{width:100%;height:49px;border:1px solid #e3e8df;border-radius:12px;background:#f7f8f4;padding:0 14px;font:500 13px 'DM Sans',sans-serif;outline:none}.field input:focus{border-color:#81a978;box-shadow:0 0 0 4px #8fb57d20}.help{font-size:10px;color:#7d8981;margin-top:6px}.role{display:flex;align-items:center;gap:11px;border:1px solid #e4e9df;background:#f7f9f4;border-radius:12px;padding:13px;color:#4c6254;font-size:12px}.role i{font-size:17px;color:#54805e}.role strong{display:block;color:#22392b;margin-bottom:2px}.role small{display:block;color:#74817a;font-size:10px}.submit{width:100%;height:50px;margin-top:18px;border:0;border-radius:12px;background:#183e34;color:#fff;font:800 13px 'DM Sans',sans-serif;cursor:pointer}.submit:hover{background:#245548}.alert{border:1px solid #f2d4d0;background:#fff0ef;color:#98483f;border-radius:11px;padding:11px 13px;margin-bottom:17px;font-size:12px}.signin{text-align:center;font-size:12px;color:#74817a;margin:20px 0 0}.signin a{color:#477651;font-weight:800;text-decoration:none}.privacy{margin-top:20px;padding-top:17px;border-top:1px solid #e8e9e1;color:#7a867e;font-size:10px;line-height:1.65}
        .mark{background:#fff;border:1px solid #e5e9e0;padding:2px;overflow:hidden}.mark img{display:block;width:100%;height:100%;object-fit:contain}
        @media(max-width:480px){body{padding:14px}.card{padding:28px 22px;border-radius:20px}.card h1{font-size:25px}}
    </style>
</head>
<body>
<main class="card">
    <a class="back" href="login.php"><i class="bi bi-arrow-left"></i> Kembali ke login</a>
    <div class="mark"><img src="assets/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo"></div>
    <div class="eyebrow">Akun portal siswa</div>
    <h1>Buat akun siswa</h1>
    <p class="intro">Buat akun setelah mengisi formulir PPDB. NISN dan tanggal lahir akan dicocokkan dengan data pendaftaranmu. <a href="form_pendaftaran.php" style="color:#477651;font-weight:800;text-decoration:none">Isi formulir PPDB</a></p>
    <?php if ($pesanError !== ''): ?><div class="alert" role="alert"><?php echo htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
    <form action="proses_daftar_akun.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="field"><label for="nisn">NISN</label><input id="nisn" name="nisn" type="text" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="Masukkan 10 digit NISN" autocomplete="username" required><div class="help">Gunakan NISN yang sama saat mengisi formulir pendaftaran PPDB.</div></div>
        <div class="field"><label for="tanggal_lahir">Tanggal lahir</label><input id="tanggal_lahir" name="tanggal_lahir" type="date" required></div>
        <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required></div>
        <div class="field"><label for="konfirmasi_password">Ulangi kata sandi</label><input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="8" autocomplete="new-password" placeholder="Masukkan kata sandi sekali lagi" required></div>
        <div class="field"><label>Role akun</label><div class="role"><i class="bi bi-mortarboard-fill"></i><span><strong>Siswa</strong><small>Role akun siswa ditetapkan otomatis saat pendaftaran.</small></span></div></div>
        <button class="submit" type="submit">Buat akun <i class="bi bi-arrow-right"></i></button>
    </form>
    <p class="signin">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    <div class="privacy">Kata sandi disimpan dalam bentuk hash. Pendaftaran akun publik hanya membuat role Siswa; role Admin dikelola secara terpisah.</div>
</main>
</body>
</html>
