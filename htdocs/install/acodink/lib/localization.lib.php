<?php
/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Regional configuration and country resolution.
 * GPL-3.0-or-later.
 */

declare(strict_types=1);

require_once __DIR__.'/profiles.lib.php';


/* ==========================================================
 * 01. Mexican localization settings
 * ========================================================== */

function acodinkMexicoSettings(): array
{
    $locale = acodinkReadJson(
        __DIR__.'/../locales/es_MX.json'
    );

    $expected = [
        'country'  => 'MX',
        'language' => 'es_MX',
        'currency' => 'MXN',
        'timezone' => 'America/Mexico_City',
        'paper'    => 'LETTER',
        'theme'    => 'eldy',
    ];

    foreach ($expected as $key => $value) {

        if (($locale[$key] ?? null) !== $value) {
            throw new RuntimeException(
                'Configuración regional inválida: '.$key
            );
        }
    }

    return [
        'locale' => $locale,

        'taxes' => acodinkReadJson(
            __DIR__.'/../taxes/MX.json'
        ),

        'constants_preview' => [
            'MAIN_LANG_DEFAULT' => 'es_MX',
            'MAIN_MONNAIE'      => 'MXN',
        ],
    ];
}


/* ==========================================================
 * 02. Native country resolution
 * ========================================================== */

function acodinkResolveMexico($db, $langs): array
{
    require_once DOL_DOCUMENT_ROOT
        .'/core/lib/company.lib.php';

    $country = getCountry(
        'MX',
        'all',
        $db,
        $langs,
        0
    );

    if (
        !is_array($country)
        || (int) ($country['id'] ?? 0) <= 0
        || ($country['code'] ?? '') !== 'MX'
        || empty($country['label'])
    ) {
        throw new RuntimeException(
            'México no está disponible en el catálogo de países.'
        );
    }

    return [
        'id'    => (int) $country['id'],
        'code'  => $country['code'],
        'label' => $country['label'],
    ];
}


/* ==========================================================
 * 03. Native regional constant mapping
 * ========================================================== */

function acodinkRegionalConstants($db, $langs): array
{
    $settings = acodinkMexicoSettings();
    $country = acodinkResolveMexico($db, $langs);

    return [
        'MAIN_INFO_SOCIETE_COUNTRY' =>
            $country['id'].':'
            .$country['code'].':'
            .$country['label'],

        'MAIN_MONNAIE' =>
            $settings['locale']['currency'],

        'MAIN_LANG_DEFAULT' =>
            $settings['locale']['language'],
    ];
}
