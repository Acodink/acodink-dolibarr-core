<?php

declare(strict_types=1);

/** ACODINK Smart Installer v2.0 — Filesystem protection. */

/* 01. Native lock locations and upgrade exceptions. */
function acodinkLockPaths(): array
{
    return [DOL_DATA_ROOT.'/install.lock', DOL_DOCUMENT_ROOT.'/install.lock'];
}

function acodinkRegularFile(string $path): bool
{
    clearstatcache(true, $path);
    return is_file($path) && !is_link($path);
}

function acodinkCreateInstallLock(): bool
{
    foreach (acodinkLockPaths() as $path) {
        if (acodinkRegularFile($path)) {
            return true;
        }
    }
    foreach (acodinkLockPaths() as $path) {
        if (is_link($path)) {
            continue;
        }
        $handle = @fopen($path, 'x');
        if ($handle === false) {
            continue;
        }
        fwrite($handle, "ACODINK Business Suite - Installation locked\n");
        fclose($handle);
        @chmod($path, 0440);
        if (acodinkRegularFile($path)) {
            return true;
        }
    }
    return false;
}

/* 02. Basic protection: remove write access without replacing credentials. */
function acodinkProtectConfiguration(): bool
{
    $path = DOL_DOCUMENT_ROOT.'/conf/conf.php';
    if (!acodinkRegularFile($path) || is_link(dirname($path))) {
        return false;
    }
    if (is_writable($path)) {
        @chmod($path, 0440);
    }
    clearstatcache(true, $path);
    return is_readable($path) && !is_writable($path);
}

/* 03. Stronger checks: independent ownership and non-writable ancestors.
 * Fail closed when the effective Unix identity cannot be determined.
 */
function acodinkIndependentPath(string $path): bool
{
    if (!function_exists('posix_geteuid') || !is_callable('posix_geteuid')) {
        return false;
    }
    $uid = posix_geteuid();
    if ($uid === 0) {
        return false;
    }
    $path = rtrim($path, '/');
    while ($path !== '') {
        clearstatcache(true, $path);
        $owner = @fileowner($path);
        if ($owner === false || $owner === $uid || is_link($path) || is_writable($path)) {
            return false;
        }
        if ($path === '/') {
            return true;
        }
        $path = dirname($path);
    }
    return false;
}

/* 04. Report basic and administrative checks separately. */
function acodinkHardeningStatus(): array
{
    clearstatcache();
    $config = DOL_DOCUMENT_ROOT.'/conf/conf.php';
    $locked = false;
    $protectedLock = false;
    $upgradeUnlock = false;
    foreach (acodinkLockPaths() as $path) {
        if (acodinkRegularFile($path)) {
            $locked = true;
            $protectedLock = $protectedLock || acodinkIndependentPath($path);
        }
        $unlock = dirname($path).'/upgrade.unlock';
        $upgradeUnlock = $upgradeUnlock || file_exists($unlock) || is_link($unlock);
    }
    $readOnly = acodinkRegularFile($config) && is_readable($config) && !is_writable($config);
    return [
        'installer_locked' => $locked && !$upgradeUnlock,
        'configuration_readonly' => $readOnly,
        'documents_writable' => is_dir(DOL_DATA_ROOT) && is_writable(DOL_DATA_ROOT),
        'lock_protected' => $protectedLock && !$upgradeUnlock,
        'configuration_protected' => $readOnly && acodinkIndependentPath($config),
        'document_root_protected' => is_dir(DOL_DOCUMENT_ROOT) && acodinkIndependentPath(DOL_DOCUMENT_ROOT),
    ];
}
