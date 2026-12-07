
<?php

/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Final installation protection screen.
 */

/* 01. Basic protection checks */

$acodinkChecks = [
    'installer_locked' => 'Instalador bloqueado',
    'configuration_readonly' => 'Archivo de configuración sin escritura',
    'documents_writable' => 'Directorio de documentos operativo',
];

/* 02. Verify basic protection status */

$acodinkBasicProtected = true;

foreach ($acodinkChecks as $key => $label) {
    if (($acodinkStatus[$key] ?? false) !== true) {
        $acodinkBasicProtected = false;
    }
}

?>

<section class="acodink-hardening">

    <h2>Protección de la instalación</h2>

    <p>Estado de seguridad de ACODINK Business Suite.</p>

    <?php foreach ($acodinkChecks as $key => $label): ?>

        <?php $passed = $acodinkStatus[$key] ?? false; ?>

        <div class="acodink-hardening-check">

            <span class="<?= $passed ? 'ok' : 'warning' ?>">

                <i class="fas <?= $passed
                    ? 'fa-check-circle'
                    : 'fa-exclamation-triangle' ?>"></i>

                <?= htmlspecialchars(
                    $label,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </span>

            <span>
                <?= $passed ? 'Correcto' : 'Pendiente' ?>
            </span>

        </div>

    <?php endforeach; ?>

    <?php if ($acodinkBasicProtected): ?>

        <div class="ok">

            <h3>¡Todo listo!</h3>

            <p>
                La instalación y la protección básica de
                ACODINK Business Suite se han completado
                correctamente.
            </p>

        </div>

    <?php else: ?>

        <div class="warning">

            Algunas comprobaciones de protección están
            pendientes. Revisa los permisos de instalación.

        </div>

    <?php endif; ?>

    <div class="center acodink-hardening-actions">

        <a class="button" href="../index.php">
            Acceder a ACODINK Business Suite
        </a>

    </div>

</section>
