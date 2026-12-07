<?php
/** ACODINK Smart Installer — declarative localization, no database writes. GPL-3.0-or-later. */
require_once __DIR__.'/profiles.lib.php';
function acodinkMexicoSettings(): array
{
    $locale = acodinkReadJson(__DIR__.'/../locales/es_MX.json');
    foreach (['country'=>'MX','language'=>'es_MX','currency'=>'MXN','timezone'=>'America/Mexico_City','paper'=>'LETTER','theme'=>'eldy'] as $key=>$value) {
        if (($locale[$key] ?? null) !== $value) throw new RuntimeException('Configuración regional inválida: '.$key);
    }
    return ['locale'=>$locale, 'taxes'=>acodinkReadJson(__DIR__.'/../taxes/MX.json'), 'constants_preview'=>['MAIN_LANG_DEFAULT'=>'es_MX','MAIN_MONNAIE'=>'MXN']];
}
