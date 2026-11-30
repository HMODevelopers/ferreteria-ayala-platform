<?php
use App\Domain\Quotes\{QuoteWorkflowRules as Flow, QuoteRules};
$s = $record;
$base = '/admin/quotes/workflow/action?kind=' . urlencode($kind) . '&id=' . $sourceId . '&action=';
?>
<div class="quote-workflow-detail">
    <section class="admin-page-head quote-workflow-heading">
        <div>
            <p class="admin-kicker">Cotizaciones · <?= e(Flow::ORIGINS[$s['origin']]) ?></p>
            <h1>Seguimiento de cotización</h1>
            <p><strong><?= e($s['folio']) ?></strong><span aria-hidden="true">·</span><?= e($s['full_name']) ?></p>
        </div>
    </section>

    <section class="admin-panel quote-workflow-overview" aria-label="Resumen de la solicitud">
        <header class="quote-workflow-summary-head">
            <div><span class="quote-stage" data-stage="<?= e($s['stage']) ?>"><?= e(Flow::STAGES[$s['stage']]) ?></span><p>Estado actual de la atención</p></div>
            <div class="quote-workflow-owner"><span>Responsable</span><strong><?= e($s['assigned_name'] ?? 'Sin asignar') ?></strong></div>
        </header>
        <dl class="customer-detail-list quote-workflow-contact-grid">
            <?php foreach (['branch_name' => 'Sucursal', 'email' => 'Correo', 'phone' => 'Teléfono / WhatsApp'] as $key => $label): ?>
                <div><dt><?= e($label) ?></dt><dd><?= e(($s[$key] ?? '') ?: 'Sin registrar') ?></dd></div>
            <?php endforeach ?>
        </dl>
        <?php if ($s['notes']): ?><div class="quote-workflow-note"><span>Nota de recepción</span><p><?= e($s['notes']) ?></p></div><?php endif ?>
    </section>

    <div class="quote-workflow-layout">
        <main class="quote-workflow-primary">
            <section class="admin-panel quote-workflow-request">
                <header class="quote-workflow-section-head"><div><span>Solicitud original</span><h2>Lo que pidió el cliente</h2></div><strong><?= e((string) count($requested)) ?> <?= count($requested) === 1 ? 'partida' : 'partidas' ?></strong></header>
                <ul class="quote-requested-items">
                    <?php foreach ($requested as $index => $item): ?>
                        <li>
                            <span class="quote-item-number" aria-hidden="true"><?= e((string) ($index + 1)) ?></span>
                            <div class="quote-item-copy"><strong><?= e($item['description']) ?></strong><?php if (!empty($item['observations'])): ?><small><?= e($item['observations']) ?></small><?php endif ?></div>
                            <span class="quote-item-quantity"><b><?= e($item['quantity']) ?></b> <?= e($item['unit'] ?? '') ?></span>
                        </li>
                    <?php endforeach ?>
                </ul>
                <p class="quote-workflow-hint quote-workflow-preserved">La solicitud original se conserva aunque se acuerden sustituciones, cantidades diferentes o productos retirados.</p>
            </section>

            <?php if ($quote): ?>
                <section class="admin-panel quote-workflow-result">
                    <header class="quote-workflow-section-head"><div><span>Documento comercial</span><h2>Productos y resultado económico</h2></div><strong>Versión <?= e($version['version_number']) ?></strong></header>
                    <p class="quote-workflow-hint"><?= e($quote['folio']) ?> · <?= e(QuoteRules::LABELS[$quote['status']] ?? $quote['status']) ?></p>
                    <ul class="quote-requested-items quote-priced-items">
                        <?php foreach ($pricedItems as $index => $item): ?>
                            <li>
                                <span class="quote-item-number" aria-hidden="true"><?= e((string) ($index + 1)) ?></span>
                                <div class="quote-item-copy"><strong><?= e($item['description']) ?></strong><small>Disponible ahora: <?= e($item['availability']['available_quantity'] ?? '0') ?></small></div>
                                <span class="quote-item-quantity"><?= e($item['quantity']) ?><small><?= $item['unit_price'] === null ? 'Precio pendiente' : '$' . e($item['unit_price']) . ' c/u' ?></small></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                    <div class="quote-workflow-total"><span>Total <small>MXN</small></span><strong>$<?= e($version['total']) ?></strong></div>
                    <div class="quote-toolbar quote-workflow-document-actions">
                        <a class="admin-secondary-button" data-admin-form-link href="/admin/quotes/detail?id=<?= e($quote['id']) ?>">Ver documento y operaciones</a>
                        <?php if ($canEditDocument && $version['status'] === 'draft'): ?><a class="admin-primary-button" data-admin-form-link href="/admin/quotes/edit?id=<?= e($quote['id']) ?>">Ajustar productos y precios</a><?php endif ?>
                        <?php if ($version['status'] === 'issued'): ?><a class="admin-secondary-button" href="/admin/quotes/pdf?id=<?= e($quote['id']) ?>">Descargar PDF</a><?php endif ?>
                    </div>
                </section>
            <?php endif ?>
        </main>

        <aside class="quote-workflow-sidebar">
            <?php if ($canWrite || ($canTake ?? false)): ?>
                <section class="admin-panel quote-workflow-next-step">
                    <header class="quote-workflow-section-head"><div><span>Siguiente paso</span><h2>Continúa la atención</h2></div></header>
                    <p class="quote-workflow-hint">Registra faltantes y acuerdos. Verificar existencias no aparta mercancía.</p>
                    <div class="quote-workflow-actions">
                        <?php if (!$canWrite && ($canTake ?? false)): ?><a class="admin-secondary-button" data-admin-form-link href="<?= e($base . 'take') ?>">Tomar atención de la cotización</a><?php endif ?>
                        <?php if ($canWrite): ?>
                            <?php if ($s['assigned_user_id'] === null || $s['stage'] === 'received'): ?><a class="admin-secondary-button" data-admin-form-link href="<?= e($base . 'take') ?>">Iniciar verificación</a><?php endif ?>
                            <?php if (!$s['quote_id'] && $canPrepare): ?><a class="admin-primary-button" data-admin-form-link href="/admin/quotes/workflow/prepare?kind=<?= e($kind) ?>&amp;id=<?= e($sourceId) ?>">Relacionar productos y calcular</a><?php endif ?>
                            <?php if (in_array($s['stage'], ['received', 'verifying', 'verified', 'waiting_customer'], true)): ?><a class="admin-secondary-button" data-admin-form-link href="<?= e($base . 'waiting') ?>">Hay faltantes / consultar al cliente</a><?php endif ?>
                            <a class="admin-secondary-button" data-admin-form-link href="<?= e($base . 'contact') ?>">Registrar contacto</a>
                            <?php if ($s['stage'] === 'waiting_customer'): ?><a class="admin-primary-button" data-admin-form-link href="<?= e($base . 'resume') ?>">Registrar respuesta del cliente</a><?php endif ?>
                            <?php if ($quote && $s['stage'] !== 'waiting_customer'): ?><a class="admin-secondary-button" data-admin-form-link href="<?= e($base . 'verify') ?>">Confirmar verificación</a><?php endif ?>
                            <?php if ($quote && $version['status'] === 'issued' && $s['stage'] === 'verified'): ?><a class="admin-primary-button" data-admin-form-link href="<?= e($base . 'ready') ?>">Marcar lista para enviar</a><?php endif ?>
                            <?php if ($quote && $version['status'] === 'issued' && in_array($s['stage'], ['verified', 'ready'], true)): ?><a class="admin-primary-button" data-admin-form-link href="<?= e($base . 'send') ?>">Registrar envío al cliente</a><?php endif ?>
                        <?php endif ?>
                    </div>
                </section>
            <?php endif ?>

            <section class="admin-panel quote-workflow-history">
                <header class="quote-workflow-section-head"><div><span>Actividad</span><h2>Historial de atención</h2></div></header>
                <?php if (!$events): ?>
                    <div class="quote-workflow-empty-history"><span aria-hidden="true">○</span><p>Las acciones de verificación, contacto y envío aparecerán aquí.</p></div>
                <?php else: ?>
                    <ol>
                        <?php foreach ($events as $event): ?>
                            <li>
                                <strong><?= e(['received' => 'Cotización recibida', 'take' => 'Verificación iniciada', 'waiting' => 'Pendiente de respuesta', 'contact' => 'Contacto con el cliente', 'resume' => 'Respuesta registrada', 'prepare' => 'Productos y precios preparados', 'verify' => 'Existencias y precios verificados', 'ready' => 'Lista para enviar', 'send' => 'Envío registrado'][$event['action']] ?? 'Seguimiento actualizado') ?></strong>
                                <p><?= e($event['note']) ?></p>
                                <?php if ($event['channel']): ?><span><?= e(Flow::ORIGINS[$event['channel']] ?? $event['channel']) ?> · <?= e($event['recipient']) ?></span><?php endif ?>
                                <small><?= e($event['actor_name']) ?> · <?= e($event['created_at']) ?> UTC<?= ($event['document_version'] ?? null) ? ' · Versión ' . e($event['document_version']) : '' ?></small>
                            </li>
                        <?php endforeach ?>
                    </ol>
                <?php endif ?>
            </section>
        </aside>
    </div>
</div>
