<section class="b-s-tour-more" style="background-image: url({{ optional($houseType->svgImage)->getUrl('index') }})">
	<div class="l-container-fix b-s-tour-more__container">
		<span class="b-title-big-2 b-s-tour-more__title">{{ $houseType->title }}</span>
		<a class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" href="{{ $houseType->href }}">
			<span>Вернуться к описанию дома</span>
		</a>
	</div>
</section>