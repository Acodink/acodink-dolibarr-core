<?php

declare(strict_types=1);

/** ACODINK Smart Installer v2.0 — Authorized hardening controller. */
require_once __DIR__.'/acodink/lib/security.lib.php';

// 01. Consume the single-use authorization before any filesystem change.
try {
    acodinkValidateHardeningToken();
} catch (Throwable $e) {
    acodinkRejectInstallerRequest();
}

// 02. Load the native environment. Never bypass the native lock check.
require_once __DIR__.'/inc.php';
require_once __DIR__.'/acodink/lib/hardening.lib.php';

// 03. Apply basic protection and report actual permissions.
acodinkCreateInstallLock();
acodinkProtectConfiguration();
$acodinkStatus = acodinkHardeningStatus();

// 04. Render the result.
pHeader('Protección de la instalación', 'hardening');
require __DIR__.'/acodink/templates/hardening.tpl.php';
pFooter(1);
