<?php
/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Business provisioning engine.
 * GPL-3.0-or-later.
 */

declare(strict_types=1);

require_once __DIR__.'/profiles.lib.php';
require_once __DIR__.'/localization.lib.php';
require_once __DIR__.'/company.lib.php';


/* ==========================================================
 * 01. Business provisioning plan
 * ========================================================== */

function acodinkProvisioningPlan(
    string $profile,
    string $moduleDir
): array
{
    $modules = acodinkProfileModules($profile);
    $missing = [];

    foreach ($modules as $module) {

        if (!is_readable(
            $moduleDir.'/'.$module.'.class.php'
        )) {
            $missing[] = $module;
        }
    }

    return [
        'profile'          => $profile,
        'modules'          => $modules,
        'missing'          => $missing,
        'settings'         => acodinkMexicoSettings(),
        'ready_for_review' => empty($missing),
    ];
}


/* ==========================================================
 * 02. Installer request validation
 * ========================================================== */

function acodinkPrepareInstallation(
    array $input,
    string $moduleDir
): array
{
    $company = acodinkValidateCompany($input);

    if (!$company['valid']) {
        return [
            'valid'  => false,
            'errors' => $company['errors'],
        ];
    }

    $profile = $input['acodink_business_profile'] ?? '';

    $allowed = [
        'business',
        'services',
        'retail',
        'distribution',
        'industry',
        'technology',
        'maintenance',
        'custom',
    ];

    if (
        !is_string($profile)
        || !in_array($profile, $allowed, true)
    ) {
        return [
            'valid' => false,
            'errors' => [
                'profile' => 'Perfil empresarial inválido.',
            ],
        ];
    }

    $plan = acodinkProvisioningPlan(
        $profile,
        $moduleDir
    );

    if (!$plan['ready_for_review']) {
        return [
            'valid' => false,
            'errors' => [
                'modules' => 'Existen módulos no disponibles.',
            ],
        ];
    }

    return [
        'valid'   => true,
        'company' => $company['data'],
        'plan'    => $plan,
        'errors'  => [],
    ];
}
/* ==========================================================
 * 03. Business configuration persistence
 * ========================================================== */

function acodinkApplyBusinessConfiguration(
    $db,
    $conf,
    $langs,
    array $installation
): void
{
    global $mysoc;

    if (
        empty($installation['valid'])
        || empty($installation['plan']['ready_for_review'])
    ) {
        throw new RuntimeException(
            'El plan de instalación no es válido.'
        );
    }

    require_once DOL_DOCUMENT_ROOT
        .'/core/lib/admin.lib.php';

    require_once DOL_DOCUMENT_ROOT
        .'/societe/class/societe.class.php';

    // 01. Build company configuration.
    $constants = acodinkCompanyConstants(
        $installation['company']
    );

    // 02. Resolve regional configuration.
    $regional = acodinkRegionalConstants(
        $db,
        $langs
    );

    // Native installer handles the language separately.
    unset($regional['MAIN_LANG_DEFAULT']);

    $constants = array_merge(
        $constants,
        $regional
    );

    // 03. Store selected business profile.
    $constants['ACODINK_BUSINESS_PROFILE'] =
        $installation['plan']['profile'];

    // 04. Persist configuration for the first entity.
    acodinkPersistConstants(
        $db,
        $constants,
        1
    );

    // 05. Initialize native company context.
    $mysoc = new Societe($db);
    $mysoc->setMysoc($conf);

    // 06. Verify regional context.
    if ($mysoc->country_code !== 'MX') {
        throw new RuntimeException(
            'No se pudo inicializar el contexto mexicano.'
        );
    }
}
/* ==========================================================
 * 04. Business module activation
 * ========================================================== */

function acodinkActivateBusinessModules(
    $db,
    array $installation
): array
{
    global $conf, $langs, $mysoc;

    if (
        empty($installation['valid'])
        || empty($installation['plan']['ready_for_review'])
    ) {
        throw new RuntimeException(
            'El plan de módulos no es válido.'
        );
    }

    require_once DOL_DOCUMENT_ROOT
        .'/core/lib/admin.lib.php';

    $modules = array_unique(
        $installation['plan']['modules']
    );

    $activated = [];

    // Verify supplier module compatibility.
    if (getDolGlobalString('MAIN_USE_NEW_SUPPLIERMOD')) {
        throw new RuntimeException(
            'Configuración de proveedores incompatible.'
        );
    }

    foreach ($modules as $module) {

        // 01. Validate module identifier.
        if (!preg_match('/^mod[A-Za-z0-9]+$/D', $module)) {
            throw new RuntimeException(
                'Identificador de módulo inválido.'
            );
        }

        // 02. Resolve native module descriptor.
        $file = DOL_DOCUMENT_ROOT
            .'/core/modules/'
            .$module.'.class.php';

        if (!is_readable($file)) {
            throw new RuntimeException(
                'Módulo no disponible: '.$module
            );
        }

        require_once $file;

        if (!class_exists($module)) {
            throw new RuntimeException(
                'Clase de módulo no disponible: '.$module
            );
        }

        // 03. Initialize native module descriptor.
        $descriptor = new $module($db);

        // 04. Activate module and its dependencies.
        $result = activateModule($module, 1);

        if (
            !is_array($result)
            || !empty($result['errors'])
        ) {
            throw new RuntimeException(
                'Error al activar el módulo: '.$module
            );
        }

        // 05. Verify activation in configuration.
        if (
            empty($descriptor->const_name)
            || !getDolGlobalString($descriptor->const_name)
        ) {
            throw new RuntimeException(
                'No se pudo confirmar el módulo: '.$module
            );
        }

        $activated[] = $module;
    }

    return $activated;
}
