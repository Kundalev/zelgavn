@once
<style>
.b-range_public-unavailable { opacity: .5; }
.b-range_public-unavailable .noUi-handle { position: absolute; pointer-events: none; cursor: default; }
.b-range_public-unavailable .noUi-handle-lower { left: 0; right: auto; }
.b-range_public-unavailable .noUi-handle-upper { right: 0; }
</style>
@endonce
<div class="b-range b-range_public-unavailable" data-public-price-placeholder="true" aria-disabled="true">
    <div class="noUi-target noUi-ltr noUi-horizontal" aria-hidden="true">
        <span class="noUi-handle noUi-handle-lower"><span class="noUi-touch-area"></span></span>
        <span class="noUi-handle noUi-handle-upper"><span class="noUi-touch-area"></span></span>
    </div>
    <div class="b-range__content">
        <div class="b-range__label"><span class="b-range__text">0</span></div>
        <div class="b-range__label"><span class="b-range__text">Не указано</span></div>
    </div>
</div>
