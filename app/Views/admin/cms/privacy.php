<section class="admin-page-head"><div><p class="admin-kicker">Administración</p><h1>Aviso de privacidad</h1><p>Este aviso es general para todas las sucursales y se utiliza en los formularios públicos.</p></div><?php if($current):?><a class="admin-secondary-button" href="/legal?document=privacy" target="_blank" rel="noopener">Ver aviso público</a><?php endif?></section>
<?php if($error):?><p class="admin-alert admin-alert-error" role="alert"><?= e($error) ?></p><?php endif?>
<form class="admin-panel admin-form" method="post" action="/admin/privacy">
    <input type="hidden" name="_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="operation_key" value="<?= e(($values['operation_key']??'')?:bin2hex(random_bytes(24))) ?>">
    <input type="hidden" name="expected_version" value="<?= e($values['expected_version']??($current['id']??'0')) ?>">
    <label class="admin-field"><span>Título público *</span><input name="title" maxlength="180" required value="<?= e($values['title']??'') ?>"></label>
    <label class="admin-field"><span>Texto del aviso *</span><textarea name="body" rows="18" maxlength="40000" required><?= e($values['body']??'') ?></textarea><small>Introduce el texto aprobado por la empresa. Se muestra como texto; no se interpreta HTML.</small></label>
    <button class="admin-primary-button" type="submit">Guardar aviso</button>
</form>
<?php if($current):?><section class="admin-panel"><h2>Vista previa del aviso vigente</h2><h3><?= e($current['title']) ?></h3><div class="cms-prose"><?= e($current['body']) ?></div></section><?php endif?>
