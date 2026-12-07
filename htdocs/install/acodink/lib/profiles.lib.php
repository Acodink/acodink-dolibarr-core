<?php
/** ACODINK Smart Installer — profile loading (GPL-3.0-or-later). */
function acodinkReadJson(string $path): array
{
    $raw = file_get_contents($path);
    if ($raw === false) throw new RuntimeException('No se pudo leer el archivo.');
    $data = json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($data) || ($data['schema_version'] ?? null) !== 1) throw new RuntimeException('Esquema inválido.');
    return $data;
}

/** Resolve only bundled profiles; never accept paths from a request. */
function acodinkProfileModules(string $id, array $visited = []): array
{
    $allowed = ['base','business','services','retail','distribution','industry','technology','maintenance','custom'];
    if (!in_array($id, $allowed, true) || in_array($id, $visited, true)) throw new RuntimeException('Perfil inválido o herencia circular.');
    $data = acodinkReadJson(__DIR__.'/../profiles/'.$id.'.json');
    if (($data['id'] ?? null) !== $id || !isset($data['modules']) || !is_array($data['modules']) || !array_is_list($data['modules']) || !array_key_exists('extends', $data)) throw new RuntimeException('Perfil mal formado.');
    $parent = $data['extends'];
    if ($parent !== ($id === 'base' ? null : 'base')) throw new RuntimeException('Herencia inválida.');
    $modules = $parent === null ? ['modFournisseur'] : acodinkProfileModules($parent, [...$visited, $id]);
    foreach ($data['modules'] as $module) {
        if (!is_string($module) || !preg_match('/\Amod[A-Za-z0-9]+\z/', $module) || in_array($module, ['modSupplierOrder','modSupplierInvoice'], true)) throw new RuntimeException('Módulo no permitido.');
        $modules[] = $module;
    }
    return array_values(array_unique($modules));
}
