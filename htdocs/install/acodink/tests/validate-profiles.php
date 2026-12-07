<?php
// CLI only: never expose diagnostics via HTTP.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__.'/../lib/provisioning.lib.php';
$dir = $argv[1] ?? dirname(__DIR__, 3).'/core/modules';
try {
    $failed = false;
    foreach (['base','business','services','retail','distribution','industry','technology','maintenance','custom'] as $id) {
        $plan = acodinkProvisioningPlan($id, $dir);
        echo $id.': '.count($plan['modules']).' módulos; '.($plan['missing'] ? 'FALTAN '.implode(', ', $plan['missing']) : 'OK').PHP_EOL;
        $failed = $failed || (bool)$plan['missing'];
    }
    foreach (['../base','unknown'] as $bad) {
        try { acodinkProfileModules($bad); throw new LogicException('Se aceptó un perfil inválido'); }
        catch (RuntimeException $expected) { echo 'Rechazo correcto: '.$bad.PHP_EOL; }
    }
    exit($failed ? 1 : 0);
} catch (Throwable $e) { fwrite(STDERR, $e->getMessage().PHP_EOL); exit(1); }
