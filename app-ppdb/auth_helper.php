<?php
function mulaiSesi(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $httpsAktif = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $httpsAktif,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function tokenCsrf(): string
{
    mulaiSesi();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfValid(): bool
{
    mulaiSesi();
    $tokenKirim = $_POST['csrf_token'] ?? '';
    return is_string($tokenKirim)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $tokenKirim);
}

function perluLogin(): void
{
    mulaiSesi();
    if (empty($_SESSION['akun'])) {
        header('Location: login.php');
        exit;
    }
}
?>
