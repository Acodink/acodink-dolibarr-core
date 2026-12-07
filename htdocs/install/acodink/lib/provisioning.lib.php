<?php
/** ACODINK Smart Installer — read-only preflight. GPL-3.0-or-later. */
require_once __DIR__.'/profiles.lib.php';
require_once __DIR__.'/localization.lib.php';
function acodinkProvisioningPlan(string $profile, string $moduleDir): array
{
    $modules = acodinkProfileModules($profile);
    $missing = [];
    foreach ($modules as $module) {
        if (!is_readable($moduleDir.'/'.$module.'.class.php')) $missing[] = $module;
    }
    return ['profile'=>$profile,'modules'=>$modules,'missing'=>$missing,'settings'=>acodinkMexicoSettings(),'ready_for_review'=>!$missing];
}
