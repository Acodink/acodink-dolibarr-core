<?php
declare(strict_types=1);

/** ACODINK Smart Installer — shared module checks. */
function acodinkModuleDescriptor($db, string $module)
{
    if (!preg_match('/^mod[A-Za-z0-9]+$/D', $module)) {
        throw new RuntimeException('Identificador de módulo inválido.');
    }
    $file = DOL_DOCUMENT_ROOT.'/core/modules/'.$module.'.class.php';
    if (!is_readable($file)) {
        throw new RuntimeException('Módulo no disponible: '.$module);
    }
    require_once $file;
    if (!class_exists($module, false)) {
        throw new RuntimeException('Clase no disponible: '.$module);
    }
    return new $module($db);
}

function acodinkAssertModuleEnabled($db, $descriptor, string $module): void
{
    $name = $descriptor->const_name ?? '';
    if (!is_string($name) || !preg_match('/^MAIN_MODULE_[A-Z0-9_]+$/D', $name)) {
        throw new RuntimeException('Constante de módulo inválida: '.$module);
    }
    // User is global; business modules belong to the first entity.
    $entity = $module === 'modUser' ? 0 : 1;
    if ((string) dolibarr_get_const($db, $name, $entity) !== '1'
        || !getDolGlobalString($name)) {
        throw new RuntimeException('No se pudo confirmar el módulo: '.$module);
    }
}

/** Log only controlled metadata; native exception messages may contain secrets. */
function acodinkLogModuleFailure(string $module, string $stage, Throwable $e): void
{
    error_log('ACODINK module='.$module.' stage='.$stage.' exception='.get_class($e)
        .' source='.basename($e->getFile()).':'.$e->getLine());
}
