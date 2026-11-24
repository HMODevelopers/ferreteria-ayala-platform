<?php $promotionCount=count($promotions); ?>
<section class="container promotion-section" aria-labelledby="promotions-heading">
    <header class="promotion-section-head">
        <div><p class="eyebrow">OPORTUNIDADES PARA TU PROYECTO</p><h2 id="promotions-heading">Promociones vigentes.</h2><p>Consulta la información publicada y revisa sus condiciones antes de solicitar una cotización.</p></div>
        <?php if($promotionCount>1):?><div class="promotion-carousel-controls"><button type="button" data-promotion-prev aria-label="Ver promoción anterior"><?= icon('arrow') ?></button><button type="button" data-promotion-next aria-label="Ver promoción siguiente"><?= icon('arrow') ?></button><button type="button" class="promotion-motion-control" data-promotion-motion aria-label="Pausar cambio automático" aria-pressed="false" hidden><span aria-hidden="true">Ⅱ</span></button></div><?php endif?>
    </header>
    <?php if($promotionCount===0):?><div class="promotion-grid is-empty"><?php component('section-empty',['title'=>'Promociones en preparación','message'=>'No hay promociones publicadas en este momento.']);?></div>
    <?php elseif($promotionCount===1):?><div class="promotion-grid is-single"><?php component('promotion-banner',['promotion'=>$promotions[0],'isDemo'=>$isDemo]);?></div>
    <?php else:?><div class="promotion-carousel" data-promotion-carousel><div class="swiper promotion-swiper" aria-label="Promociones publicadas"><div class="swiper-wrapper"><?php foreach($promotions as $promotion):?><div class="swiper-slide"><?php component('promotion-banner',['promotion'=>$promotion,'isDemo'=>$isDemo]);?></div><?php endforeach?></div></div></div><?php endif?>
</section>
