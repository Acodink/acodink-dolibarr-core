<?php
/** ACODINK Smart Installer — UI preview. GPL-3.0-or-later. */
require_once __DIR__.'/provisioning.lib.php';
function acodinkWizardProfiles(): array
{
    $labels = ['business'=>'Administración empresarial','services'=>'Servicios profesionales','retail'=>'Comercio y punto de venta','distribution'=>'Distribución y logística','industry'=>'Manufactura y producción','technology'=>'Tecnología y servicios informáticos','maintenance'=>'Mantenimiento y servicio técnico','custom'=>'Configuración personalizada'];
    $profiles = [];
    foreach ($labels as $id => $label) {
        $profiles[$id] = ['label'=>$label,'count'=>count(acodinkProfileModules($id))];
    }
    return $profiles;
}
