<?php

declare(strict_types=1);

/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Installation finalization and integrity checks.
 */

/* ==========================================================
 * 01. Transaction integrity
 * ========================================================== */

function acodinkAssertNoOpenTransaction($db): void
{
    if ((int) $db->transaction_opened !== 0) {
        throw new RuntimeException(
            'Existen transacciones pendientes.'
        );
    }
}


/* ==========================================================
 * 02. Persistent constant verification
 * ========================================================== */

function acodinkVerifyConstant(
    $db,
    string $name,
    string $expected,
    int $entity = 1
): void {
    $value = dolibarr_get_const($db, $name, $entity);

    if ((string) $value !== $expected) {
        throw new RuntimeException(
            'No se pudo verificar la constante: '.$name
        );
    }
}


/* ==========================================================
 * 03. Business module integrity
 * ========================================================== */

function acodinkVerifyBusinessModules(
    $db,
    array $modules
): void {
    foreach (array_unique($modules) as $module) {

        if (!preg_match('/^mod[A-Za-z0-9]+$/D', $module)) {
            throw new RuntimeException(
                'Identificador de módulo inválido.'
            );
        }

        $file = DOL_DOCUMENT_ROOT
            .'/core/modules/'.$module.'.class.php';

        if (!is_readable($file)) {
            throw new RuntimeException(
                'Módulo no disponible: '.$module
            );
        }

        require_once $file;

        if (!class_exists($module)) {
            throw new RuntimeException(
                'Clase no disponible: '.$module
            );
        }

        $descriptor = new $module($db);

        if (
            empty($descriptor->const_name)
            || !getDolGlobalString($descriptor->const_name)
        ) {
            throw new RuntimeException(
                'Módulo no activo: '.$module
            );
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
    $sql .= " = 'MAIN_NOT_INSTALLED'";
    $sql .= " AND entity = 0";

    $resql = $db->query($sql);

    if (!$resql) {
        throw new RuntimeException(
            'No se pudo verificar el estado de instalación.'
        );
    }

    $row = $db->fetch_object($resql);

    $db->free($resql);

    if (!$row) {
        throw new RuntimeException(
            'Respuesta de base de datos inválida.'
        );
    }

    return (int) $row->total > 0;
}
/* ==========================================================
 * 05. Controlled installation finalization
 * ========================================================== */

function acodinkFinalizeInstallation(
    $db,
    $conf,
    array $modules,
    string $version,
    string $language
): void {

    // Verify transaction integrity.
    acodinkAssertNoOpenTransaction($db);

    // Verify installation state.
    if (!acodinkInstallationMarkerExists($db)) {
        throw new RuntimeException(
            'No existe el indicador de instalación pendiente.'
        );
    }

    // Reload persistent configuration.
    $conf->setValues($db);

    // Verify requested modules.
    acodinkVerifyBusinessModules($db, $modules);

    // Verify regional configuration.
    acodinkVerifyConstant($db, 'MAIN_MONNAIE', 'MXN');

    // Start final transaction.
    if ($db->begin() !== 1) {
        throw new RuntimeException(
            'No se pudo iniciar la transacción final.'
        );
    }

    try {

        // Installation constants.
        $constants = [
            ['MAIN_VERSION_FIRST_INSTALL', $version, 0],
            ['MAIN_VERSION_LAST_INSTALL', $version, 0],
            ['MAIN_LANG_DEFAULT', $language, 1],
        ];

        foreach ($constants as [$name, $value, $entity]) {

            $result = dolibarr_set_const(
                $db,
                $name,
                $value,
                'chaine',
                0,
                '',
                $entity
            );

            if ($result !== 1) {
                throw new RuntimeException(
                    'No se pudo guardar: '.$name
                );
            }

            acodinkVerifyConstant(
                $db,
                $name,
                $value,
                $entity
            );
        }

        // Verify transaction nesting.
        if ((int) $db->transaction_opened !== 1) {
            throw new RuntimeException(
                'Nivel de transacción inesperado.'
            );
        }

        // Remove incomplete installation marker.
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."const";
        $sql .= " WHERE ".$db->decrypt('name');
        $sql .= " = 'MAIN_NOT_INSTALLED'";
        $sql .= " AND entity = 0";

        if (!$db->query($sql)) {
            throw new RuntimeException(
                'No se pudo finalizar la instalación.'
            );
        }

        if (acodinkInstallationMarkerExists($db)) {
            throw new RuntimeException(
                'El indicador de instalación permanece activo.'
            );
        }

        // Confirm final transaction.
        if ($db->commit() !== 1) {
            throw new RuntimeException(
                'No se pudo confirmar la instalación.'
            );
        }

    } catch (Throwable $e) {

        while ((int) $db->transaction_opened > 0) {
            $db->rollback();
        }

        throw $e;
    }
}
