<?php
/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Company data validation.
 * GPL-3.0-or-later.
 */

declare(strict_types=1);


/* ==========================================================
 * 01. Company field definitions
 * ========================================================== */

function acodinkCompanyFields(): array
{
    return [
        'company_name' => 255,
        'trade_name'   => 255,
        'rfc'          => 13,
        'address'      => 255,
        'zip'          => 5,
        'city'         => 100,
        'phone'        => 50,
        'email'        => 255,
        'website'      => 255,
    ];
}


/* ==========================================================
 * 02. Input validation and normalization
 * ========================================================== */

function acodinkValidateCompany(array $input): array
{
    $company = [];
    $errors = [];

    foreach (acodinkCompanyFields() as $field => $maxLength) {

        $raw = $input['acodink_'.$field] ?? '';

        if (!is_string($raw)) {
            $errors[$field] = 'Formato de campo inválido.';
            continue;
        }

        $value = trim($raw);

        if (
            !mb_check_encoding($value, 'UTF-8')
            || mb_strlen($value, 'UTF-8') > $maxLength
            || preg_match('/[\x00-\x1F\x7F<>]/u', $value)
        ) {
            $errors[$field] = 'Contenido o longitud inválidos.';
            continue;
        }

        $company[$field] = $value;
    }

    if (!empty($errors)) {
        return [
            'valid' => false,
            'data' => [],
            'errors' => $errors,
        ];
    }


// Normalize company legal name and Mexican tax identifier.
$company['company_name'] = mb_strtoupper(
    $company['company_name'],
    'UTF-8'
);

$company['rfc'] = mb_strtoupper(
    $company['rfc'],
    'UTF-8'
);

// Required company name.
if ($company['company_name'] === '') {
    $errors['company_name'] = 'La razón social es obligatoria.';
} elseif (mb_strlen($company['company_name'], 'UTF-8') > 255) {
    $errors['company_name'] = 'La razón social excede la longitud permitida.';
}

    // RFC structural validation.
    if (
        $company['rfc'] !== ''
        && !preg_match(
            '/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/uD',
            $company['rfc']
        )
    ) {
        $errors['rfc'] = 'El formato del RFC no es válido.';
    }

    // Mexican postal code.
    if (
        $company['zip'] !== ''
        && !preg_match('/^[0-9]{5}$/D', $company['zip'])
    ) {
        $errors['zip'] = 'El código postal debe tener cinco dígitos.';
    }

    // Email address.
    if (
        $company['email'] !== ''
        && !filter_var($company['email'], FILTER_VALIDATE_EMAIL)
    ) {
        $errors['email'] = 'El correo electrónico no es válido.';
    }

    // Website: HTTP and HTTPS only.
    if ($company['website'] !== '') {

        $scheme = strtolower(
            (string) parse_url(
                $company['website'],
                PHP_URL_SCHEME
            )
        );

        if (
            !filter_var($company['website'], FILTER_VALIDATE_URL)
            || !in_array($scheme, ['http', 'https'], true)
        ) {
            $errors['website'] = 'La dirección web no es válida.';
        }
    }

    return [
        'valid'  => empty($errors),
        'data'   => empty($errors) ? $company : [],
        'errors' => $errors,
    ];
}


/* ==========================================================
 * 03. Native ERP constant mapping
 * ========================================================== */

function acodinkCompanyConstants(array $company): array
{
    return [
        'MAIN_INFO_SOCIETE_NOM'     => $company['company_name'],
        'MAIN_INFO_SIREN'           => $company['rfc'],
        'MAIN_INFO_SOCIETE_ADDRESS' => $company['address'],
        'MAIN_INFO_SOCIETE_ZIP'     => $company['zip'],
        'MAIN_INFO_SOCIETE_TOWN'    => $company['city'],
        'MAIN_INFO_SOCIETE_TEL'     => $company['phone'],
        'MAIN_INFO_SOCIETE_MAIL'    => $company['email'],
        'MAIN_INFO_SOCIETE_WEB'     => $company['website'],

        // ACODINK-specific extension.
        'ACODINK_COMPANY_TRADE_NAME' => $company['trade_name'],
    ];
}
/* ==========================================================
 * 04. Native configuration persistence
 * ========================================================== */

function acodinkPersistConstants(
    $db,
    array $constants,
    int $entity = 1
): void
{
    foreach ($constants as $name => $value) {

        $result = dolibarr_set_const(
            $db,
            $name,
            (string) $value,
            'chaine',
            0,
            '',
            $entity
        );

        if ($result !== 1) {
            throw new RuntimeException(
                'No se pudo guardar la configuración: '.$name
            );
        }
    }
}
