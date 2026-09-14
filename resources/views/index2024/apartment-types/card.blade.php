<article class="b-card-offer b-card-offer_second">
	<div class="b-card-offer__bg" style="background-image: url({{ optional($apartmentType->previewImage)->getUrl('preview') }});"></div>
	<a class="b-card-offer__layout-link" href="{{ $apartmentType->href }}"></a>
	<div class="b-card-offer__content">
		<div class="b-card-offer__bottom">
			<span class="b-title-2 b-card-offer__title b-card-offer__title_md">{{ $apartmentType->title }}</span>
			<div class="b-card-offer__text">
				<p>{{ $apartmentType->short_content }}</p>
			</div>
			<span class="b-btn b-btn_beige b-btn_lg b-card-offer__btn snow-bg snow-top-third">Выбрать квартиру</span>
		</div>
	</div>
</article>
