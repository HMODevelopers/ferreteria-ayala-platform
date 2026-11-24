<?php $values=$reviewForm['values']??[];$rating=(string)($values['rating']??'');$reopen=!empty($reviewForm['error'])||!empty($reviewForm['success']); ?>
<div class="review-cta">
    <div><p class="eyebrow">TU EXPERIENCIA CUENTA</p><h3>¿Cómo fue tu experiencia?</h3><p>Comparte una reseña. Primero será revisada por nuestro equipo.</p></div>
    <button class="review-open-button" type="button" data-review-open>Escribir una reseña <?= icon('arrow') ?></button>
</div>
<dialog id="review-dialog" class="review-dialog" aria-labelledby="review-dialog-title" aria-describedby="review-dialog-description" <?= $reopen?'data-review-reopen':'' ?>>
    <div class="review-dialog-shell">
        <header class="review-dialog-head">
            <div><p class="eyebrow">TU EXPERIENCIA CUENTA</p><h2 id="review-dialog-title">Comparte tu reseña.</h2><p id="review-dialog-description">Tu opinión quedará pendiente y sólo aparecerá si un administrador la revisa y aprueba.</p></div>
            <button type="button" data-review-close aria-label="Cerrar formulario de reseña"><?= icon('close') ?></button>
        </header>
        <div class="review-dialog-body">
            <div class="review-form-notice" data-review-feedback role="status" aria-live="polite" hidden></div>
            <?php if($reviewForm['success']??null):?><div class="review-form-notice is-success" role="status"><strong>Reseña recibida</strong><span><?= e($reviewForm['success']) ?></span></div><?php endif?>
            <?php if($reviewForm['error']??null):?><div class="review-form-notice is-error" role="alert"><strong>Revisa el formulario</strong><span><?= e($reviewForm['error']) ?></span></div><?php endif?>
            <form class="review-form" method="post" action="/resenas" data-review-form>
                <input type="hidden" name="_token" value="<?= e($reviewForm['csrf']) ?>">
                <input type="hidden" name="operation_key" value="<?= e($reviewForm['operationKey']) ?>">
                <input type="hidden" name="privacy_version_id" value="<?= e($reviewForm['privacy']['id']) ?>">
                <label class="review-form-field"><span>Nombre para mostrar *</span><input name="author" maxlength="120" autocomplete="name" value="<?= e($values['author']??'') ?>" placeholder="Escribe tu nombre" required></label>
                <fieldset class="review-rating"><legend>Tu calificación *</legend><div><?php foreach([5,4,3,2,1] as $star):?><input class="sr-only" type="radio" name="rating" id="review-rating-<?= e($star) ?>" value="<?= e($star) ?>" <?= $rating===(string)$star?'checked':'' ?> required><label for="review-rating-<?= e($star) ?>" title="<?= e($star) ?> de 5 estrellas"><span aria-hidden="true">★</span><span class="sr-only"><?= e($star) ?> de 5 estrellas</span></label><?php endforeach?></div><small>Selecciona de 1 a 5 estrellas.</small></fieldset>
                <label class="review-form-field review-form-wide"><span>Tu reseña *</span><textarea name="body" rows="6" minlength="20" maxlength="1200" placeholder="Cuéntanos qué fue lo más útil de tu experiencia" required><?= e($values['body']??'') ?></textarea><small>Entre 20 y 1,200 caracteres. No incluyas teléfonos, domicilios ni otros datos personales.</small></label>
                <label class="review-consent review-form-wide"><input type="checkbox" name="consent" value="1" <?= ($values['consent']??'')==='1'?'checked':'' ?> required><span>Autorizo que mi nombre, calificación y reseña puedan publicarse después de su moderación. Consulté el <a href="/legal?document=privacy&amp;version=<?= e($reviewForm['privacy']['id']) ?>" target="_blank" rel="noopener">aviso de privacidad</a>.</span></label>
                <label class="review-honeypot" aria-hidden="true">Sitio web<input name="website" tabindex="-1" autocomplete="off"></label>
                <footer class="review-form-submit review-form-wide"><p>El envío no garantiza su publicación.</p><div><button class="review-cancel-button" type="button" data-review-close>Cancelar</button><button class="review-submit-button" type="submit" data-review-submit>Enviar reseña <?= icon('arrow') ?></button></div></footer>
            </form>
            <div class="review-form-loader" data-review-loader role="status" aria-live="polite" hidden><span aria-hidden="true"></span><strong>Enviando tu reseña…</strong></div>
        </div>
    </div>
</dialog>
