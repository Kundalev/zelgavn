<div class="custom-tooltip-house" style="background-image: url({{ optional($houseType->mainImage)->getUrl('preview') }});">
	<a class="custom-tooltip-house__close" data-close-tooltip="true">
		<img src="/img/close.svg">
	</a>
	<a href="{{ $houseType->showlink() }}" class="custom-tooltip-house__overlay-link"></a>
	<div class="custom-tooltip-house__top">
		@if($houseType->getRealityType())
			<span class="custom-tooltip-house__top-title">{{ $houseType->getRealityType()->title }}</span>
		@endif
		<span class="custom-tooltip-house__top-caption">{{ $houseType->title }}</span>
	</div>
	@if($apartmentsSellingCt)
	<div class="custom-tooltip-house__bottom">
		<div class="custom-tooltip-house__bottom-l">
			<div class="custom-tooltip-house__wrap">
				<span class="custom-tooltip-house__wrap-title">в продаже</span>
				<span class="custom-tooltip-house__wrap-caption">{{ $apartmentsSellingCt }} из {{ $apartmentsCt }} квартир</span>
			</div>
		</div>
{{--		<div class="custom-tooltip-house__bottom-r">--}}
{{--			<a class="custom-tooltip-house__btn js-show-hidden-tooltip-wrap"></a>--}}
{{--		</div>--}}
	</div>
	@endif
{{--	<div class="custom-tooltip-house__hidden-wrap">--}}
{{--		<div class="custom-tooltip-house__hidden-wrap-row">--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">Студии</span>--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">от 200 тыс</span>--}}
{{--		</div>--}}
{{--		<div class="custom-tooltip-house__hidden-wrap-row">--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">Студии</span>--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">от 200 тыс</span>--}}
{{--		</div>--}}
{{--		<div class="custom-tooltip-house__hidden-wrap-row">--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">Студии</span>--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">от 200 тыс</span>--}}
{{--		</div>--}}
{{--		<div class="custom-tooltip-house__hidden-wrap-row">--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">Студии</span>--}}
{{--			<span class="custom-tooltip-house__hidden-wrap-text">от 200 тыс</span>--}}
{{--		</div>--}}
{{--	</div>--}}
</div>