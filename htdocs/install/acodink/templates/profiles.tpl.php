<?php
/** ACODINK profile selector — visual preview. GPL-3.0-or-later. */
require_once __DIR__.'/../lib/wizard.lib.php';
$acodinkProfiles = acodinkWizardProfiles();
?>
<section class="acodink-wizard" aria-labelledby="acodink-profile-title">
<h3 id="acodink-profile-title">Perfil empresarial</h3>
<p class="acodink-muted">Selecciona el giro de tu empresa. Vista previa sin activación.</p>
<div class="acodink-profiles">
<?php foreach ($acodinkProfiles as $id => $profile) { ?>
<label class="acodink-profile">
<input type="radio" name="acodink_business_profile" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" data-count="<?= (int) $profile['count'] ?>" <?= $id === 'business' ? 'checked' : '' ?>>
<span><strong><?= htmlspecialchars(ucfirst($id), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($profile['label'], ENT_QUOTES, 'UTF-8') ?></small></span>
</label>
<?php } ?>
</div>
<p class="acodink-summary" aria-live="polite"><strong id="acodink-module-count"><?= (int) $acodinkProfiles['business']['count'] ?></strong> módulos solicitados, más dependencias nativas.</p>
</section>
