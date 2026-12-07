<?php
declare(strict_types=1);

/** ACODINK Smart Installer v2.0 — Interactive installation security. */

/* 01. Dedicated session and single-use CSRF token */
function acodinkInstallerSession(): void
{
    if (session_status() !== PHP_SESSION_NONE || headers_sent()) {
        throw new RuntimeException('No se puede iniciar la sesión del instalador.');
    }
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name('ACODINKINSTALL');
    if (!session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => 1,
        'cookie_secure' => $secure,
        'cookie_samesite' => 'Strict',
        'cookie_path' => '/',
    ])) {
        throw new RuntimeException('No se pudo iniciar la sesión.');
    }
}

function acodinkIssueInstallerToken(): string
{
    acodinkInstallerSession();
    $token = bin2hex(random_bytes(32));
    $_SESSION['acodink_install_token'] = $token;
    $_SESSION['acodink_install_expiry'] = time() + 1800;
    session_write_close();
    return $token;
}

function acodinkValidateInstallerToken(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        throw new RuntimeException('Método no permitido.');
    }
    acodinkInstallerSession();
    $expected = $_SESSION['acodink_install_token'] ?? null;
    $provided = $_POST['acodink_csrf'] ?? null;
    $valid = is_string($expected) && is_string($provided)
        && ($_SESSION['acodink_install_expiry'] ?? 0) >= time()
        && hash_equals($expected, $provided);
    if ($valid) {
        unset($_SESSION['acodink_install_token'], $_SESSION['acodink_install_expiry']);
    }
    session_write_close();
    if (!$valid) {
        throw new RuntimeException('Token de instalación inválido o caducado.');
    }
}

/* 02. Installation lock and MySQL connection-scoped concurrency guard */
function acodinkAssertInstallerUnlocked(): void
{
    foreach ([DOL_DATA_ROOT, DOL_DOCUMENT_ROOT] as $root) {
        if (!is_string($root) || $root === '') {
            throw new RuntimeException('Ruta de instalación inválida.');
        }
        $path = $root.'/install.lock';
        clearstatcache(true, $path);
        if (file_exists($path) || is_link($path)) {
            throw new RuntimeException('La instalación está bloqueada.');
        }
    }
}

function acodinkAcquireInstallerLock($db, string $type, string $database): string
{
    if (!in_array($type, ['mysqli', 'mysql'], true) || $database === '') {
        throw new RuntimeException('Motor de base de datos no admitido por el instalador empresarial.');
    }
    // MySQL named locks are server-wide. Use the database name, not the host alias.
    $name = 'acodink:'.substr(hash('sha256', strtolower($database)), 0, 56);
    $res = $db->query("SELECT GET_LOCK('".$name."', 0) AS acquired");
    if (!$res) {
        throw new RuntimeException('No se pudo solicitar el bloqueo.');
    }
    $row = $db->fetch_object($res);
    $db->free($res);
    if (!$row || (string) $row->acquired !== '1') {
        throw new RuntimeException('Existe otra instalación en curso o no se pudo bloquear.');
    }
    return $name;
}

function acodinkReleaseInstallerLock($db, string $name): void
{
    if (!preg_match('/^acodink:[a-f0-9]{56}$/D', $name)) {
        throw new RuntimeException('Identificador de bloqueo inválido.');
    }
    $res = $db->query("SELECT RELEASE_LOCK('".$name."') AS released");
    if (!$res) {
        throw new RuntimeException('No se pudo liberar el bloqueo.');
    }
    $row = $db->fetch_object($res);
    $db->free($res);
    if (!$row || (string) $row->released !== '1') {
        throw new RuntimeException('No se confirmó la liberación del bloqueo.');
    }
}

/* 03. Safe rejection before HTML output */
function acodinkRejectInstallerRequest(): never
{
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Solicitud de instalación rechazada. Regresa al paso anterior y vuelve a intentarlo.');
}
