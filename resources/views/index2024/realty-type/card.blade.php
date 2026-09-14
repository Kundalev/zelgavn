<article class="b-card-offer">
	@if(!empty($wide))
		<div class="b-card-offer__bg" style="background-image: url({{ optional($realtyType->smallImage)->getUrl('card_wide') }});"></div>
	@else
		<div class="b-card-offer__bg" style="background-image: url({{ optional($realtyType->smallImage)->getUrl('card') }});"></div>
	@endif
	<a class="b-card-offer__layout-link" href="{{ $realtyType->href }}"></a>
	<span class="b-title-2 b-card-offer__title-numb">{{ str_pad($loop->index+1, 2, '0', STR_PAD_LEFT) }}</span>
	<div class="b-card-offer__content">
		<div class="b-card-offer__bottom">
			<span class="b-title-2 b-card-offer__title">{{ $realtyType->title }}</span>
			<div class="b-card-offer__text">
				<p>{{ $realtyType->custom_attributes->short_content }}</p>
			</div>
			<span class="b-btn b-btn_beige b-btn_lg b-card-offer__btn snow-bg snow-top-third">Подробнее </span>
		</div>
	</div>
</article>