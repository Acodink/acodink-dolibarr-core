<?php

declare(strict_types=1);

require_once __DIR__.'/modules.lib.php';

/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 * Installation finalization and integrity checks.
 */

/* ==========================================================
 * 01. Transaction integrity
 * ========================================================== */

function acodinkAssertNoOpenTransaction($db): void
{
    if ((int) $db->transaction_opened !== 0) {
        throw new RuntimeException('Existen transacciones pendientes.');
    }
}

/** Unwind nested transactions without an unbounded retry loop. */
function acodinkRollbackFinalization($db): void
{
    for ($attempt = 0; $attempt < 32; $attempt++) {
        $before = (int) $db->transaction_opened;
        if ($before === 0) {
            return;
        }
        $result = $db->rollback();
        if (!$result || (int) $db->transaction_opened >= $before) {
            throw new RuntimeException('No se pudo revertir la transacción final.');
        }
    }
    acodinkAssertNoOpenTransaction($db);
}

/* ==========================================================
 * 02. Persistent constant verification
 * ========================================================== */

function acodinkVerifyConstant($db, string $name, string $expected, int $entity = 1): void
{
    if ($expected === '' || (string) dolibarr_get_const($db, $name, $entity) !== $expected) {
        throw new RuntimeException('No se pudo verificar la constante: '.$name);
    }
}

/* ==========================================================
 * 03. Business module integrity
 * ========================================================== */

function acodinkVerifyBusinessModules($db, array $modules): void
{
    foreach (array_unique($modules) as $module) {
        try {
            $descriptor = acodinkModuleDescriptor($db, $module);
            acodinkAssertModuleEnabled($db, $descriptor, $module);
        } catch (Throwable $e) {
            acodinkLogModuleFailure($module, 'final-verification', $e);
            throw $e;
        }
    }
}

/* ==========================================================
 * 04. Installation marker verification
 * ========================================================== */

function acodinkInstallationMarkerExists($db): bool
{
    $sql = "SELECT COUNT(*) AS total";
    $sql .= " FROM ".MAIN_DB_PREFIX."const";
    $sql .= " WHERE ".$db->decrypt('name');
    $sql .= " = 'MAIN_NOT_INSTALLED' AND entity = 0";
    $resql = $db->query($sql);
    if (!$resql) {
        throw new RuntimeException('No se pudo verificar el estado de instalación.');
    }
    $row = $db->fetch_object($resql);
    $db->free($resql);
    if (!$row) {
        throw new RuntimeException('Respuesta de base de datos inválida.');
    }
    return (int) $row->total > 0;
}

/* ==========================================================
 * 05. Controlled installation finalization
 * ========================================================== */

function acodinkFinalizeInstallation($db, $conf, array $modules, string $version, string $language): void
{
    acodinkAssertNoOpenTransaction($db);
    if (!acodinkInstallationMarkerExists($db)) {
        throw new RuntimeException('No existe el indicador de instalación pendiente.');
    }
    $conf->setValues($db);
    acodinkVerifyBusinessModules($db, $modules);
    acodinkVerifyConstant($db, 'MAIN_MONNAIE', 'MXN');

    try {
        if ($db->begin() !== 1) {
            throw new RuntimeException('No se pudo iniciar la transacción final.');
        }
        $constants = [
            ['MAIN_VERSION_FIRST_INSTALL', $version, 0],
            ['MAIN_VERSION_LAST_INSTALL', $version, 0],
            ['MAIN_LANG_DEFAULT', $language, 1],
        ];
        foreach ($constants as [$name, $value, $entity]) {
            $result = dolibarr_set_const($db, $name, $value, 'chaine', 0, '', $entity);
            if ($result !== 1) {
                throw new RuntimeException('No se pudo guardar: '.$name);
            }
            acodinkVerifyConstant($db, $name, $value, $entity);
        }
        if ((int) $db->transaction_opened !== 1) {
            throw new RuntimeException('Nivel de transacción inesperado.');
        }
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."const";
        $sql .= " WHERE ".$db->decrypt('name');
        $sql .= " = 'MAIN_NOT_INSTALLED' AND entity = 0";
        if (!$db->query($sql)) {
            throw new RuntimeException('No se pudo finalizar la instalación.');
        }
        if (acodinkInstallationMarkerExists($db)) {
            throw new RuntimeException('El indicador de instalación permanece activo.');
        }
        if ($db->commit() !== 1) {
            throw new RuntimeException('No se pudo confirmar la instalación.');
        }
        acodinkAssertNoOpenTransaction($db);
    } catch (Throwable $e) {
        try {
            acodinkRollbackFinalization($db);
        } catch (Throwable $rollbackError) {
            // Do not retry indefinitely or expose database details to the browser.
            error_log('ACODINK: finalization rollback failed; database state requires review.');
            // The caller must close the database connection and stop installation.
            throw new RuntimeException('Falló la recuperación de la transacción final.', 0, $e);
        }
        throw $e;
    }
}
