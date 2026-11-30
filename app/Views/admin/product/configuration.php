<div class="product-configuration">
    <header class="admin-page-head">
        <div>
            <p class="admin-kicker">Administración</p>
            <h1>Configuración del producto</h1>
            <p>Define qué módulos están disponibles en esta instalación. Cada tarjeta indica el efecto del cambio y las dependencias que debes resolver. Los datos se conservan al deshabilitar un módulo.</p>
        </div>
    </header>

    <ul class="product-module-list" aria-label="Módulos de la instalación">
        <?php foreach ($modules as $code => $module): ?>
            <li class="admin-panel product-module <?= $module['blocker'] === null && $module['revision'] !== null ? 'product-module-configurable' : '' ?>">
                <article aria-labelledby="module-<?= e($code) ?>">
                    <header>
                        <div>
                            <p class="product-module-type"><?= e($module['essential'] ? 'Esencial' : 'Opcional') ?> <span><?= e($code) ?></span></p>
                            <h2 id="module-<?= e($code) ?>"><?= e($module['name']) ?></h2>
                        </div>
                        <span class="admin-status <?= $module['enabled'] ? 'is-active' : '' ?>"><?= e($module['enabled'] ? 'Habilitado' : 'Deshabilitado') ?></span>
                    </header>
                    <p><?= e($module['description']) ?></p>

                    <?php if ($module['dependencies'] || $module['integrations']): ?>
                        <dl>
                            <?php if ($module['dependencies']): ?>
                                <div><dt>Requiere</dt><dd><?= e(implode(', ', $module['dependencies'])) ?></dd></div>
                            <?php endif ?>
                            <?php if ($module['integrations']): ?>
                                <div><dt>Integraciones opcionales</dt><dd><?= e(implode(', ', $module['integrations'])) ?></dd></div>
                            <?php endif ?>
                        </dl>
                    <?php endif ?>

                    <footer>
                        <?php if ($module['disableImpact'] !== null): ?>
                            <p><strong>Al deshabilitarlo.</strong> <?= e($module['disableImpact']) ?></p>
                        <?php endif ?>
                        <?php if ($module['blocker'] !== null): ?>
                            <p><strong><?= e($module['enabled'] ? 'Deshabilitar · No disponible' : 'Habilitar · No disponible') ?></strong> <?= e($module['blocker']) ?></p>
                        <?php elseif ($module['revision'] === null): ?>
                            <p>Falta registrar el módulo en esta instalación.</p>
                        <?php else: ?>
                            <?php $action = $module['enabled'] ? 'Deshabilitar' : 'Habilitar'; ?>
                            <form method="post" action="/admin/product-configuration">
                                <input type="hidden" name="_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="code" value="<?= e($code) ?>">
                                <input type="hidden" name="enabled" value="<?= e($module['enabled'] ? '0' : '1') ?>">
                                <input type="hidden" name="revision" value="<?= e($module['revision']) ?>">
                                <button type="submit" class="<?= $module['enabled'] ? 'admin-secondary-button' : 'admin-primary-button' ?>"
                                    aria-label="<?= e($action.' '.$module['name']) ?>"
                                    data-confirm-title="<?= e($action.' '.$module['name']) ?>"
                                    data-confirm="<?= e($module['enabled'] ? ($module['disableImpact'] ?? '').' Los datos y el historial se conservarán.' : 'El módulo volverá a estar disponible según los permisos y la configuración guardada.') ?>"
                                    data-confirm-label="<?= e($action) ?>"><?= e($action) ?></button>
                            </form>
                        <?php endif ?>
                    </footer>
                </article>
            </li>
        <?php endforeach ?>
    </ul>
</div>
