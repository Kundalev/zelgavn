@extends('index2024.layouts.layout', ['body_class' => 'p-housing-with-terraces'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('apartment-types.show', $page) }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray"> {{ $page->title }}</h1>
	</div>

	<section class="b-s-presintation cut-line-top mb-none">
		<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
			<svg class="icon icon-scroll ">
				<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
			</svg>
		</div>
		<div class="b-s-presintation__img-wrap">
			<div class="b-s-presintation__logo-home"></div>
			<img class="b-s-presintation__img" src="{{ optional($page->mainImage)->getUrl('index') }}" alt="" role="presentation"/>
		</div>
	</section>
	<section class="b-s-territory b-s-territory_terraces">
		<div class="b-s-territory__top">
			<div class="l-container-fix">
				<div class="b-s-territory__text">
					{!! $page->content !!}
				</div>
			</div>
		</div>
		<div class="b-s-territory__bottom">
			<div class="l-container-fix-r">
				<span class="b-label-title b-label-title_beige">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>преимущества </span>
				</span>
				<span class="b-title-big-3 b-title-big-3_content text-dark-gray">{{ optional($page->custom_attributes)->advantages_title }}</span>
				@if(optional($page->custom_attributes)->advantages->isNotEmpty())
					<div class="b-s-territory__list-desc">
						@foreach(optional($page->custom_attributes)->advantages as $advantage)
							<div class="b-desc-row">
								<span class="b-desc-row__title">{{ $advantage['short_content'] ?? '' }} </span>
								<div class="b-desc-row__text">
									<p>{{ $advantage['content'] ?? '' }}</p>
								</div>
							</div>
						@endforeach
					</div>
				@endif
				@if($page->galleryImages)
					<div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000">
						@php
							$arr = [];

							foreach ($page->galleryImages as $key => $image) {
								$arr[] = $image;
							}
							if(count($arr) > 1 && count($arr)%2) unset ($arr[count($arr) -1]);
						@endphp
						@foreach($arr as $image)
							<div>
								@if($loop->odd)
									<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_360')}}" alt="" role="presentation"/>
								@else
									<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
								@endif
							</div>
						@endforeach
					</div>
				@endif
			</div>
		</div>
	</section>
	@include('index2024.partials.apartments_list_with_filters')
{{--	@if($apartments->isNotEmpty())--}}
{{--		<section class="b-s-housing-list">--}}
{{--			<div class="l-container-fix-r">--}}
{{--				<span class="b-label-title b-label-title_dust">--}}
{{--					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>--}}
{{--					<span>Наши предложения</span>--}}
{{--				</span>--}}
{{--				<span class="b-title-big-2 b-title-big-2_content text-dust">Варианты <br><span class="text-dark-gray">планировок</span></span>--}}
{{--				<form class="b-form b-form_content js-apartment-type-form">--}}
{{--					<div class="b-form__grid b-s-filter__grid">--}}
{{--						<div class="b-form__col">--}}
{{--							@if($filtersData['rooms'] || $filtersData['hasStudio'])--}}
{{--								<label class="b-label">Количество комнат</label>--}}
{{--								<div class="b-row-checkboxes">--}}
{{--									@if($filtersData['hasStudio'])--}}
{{--										<div class="b-checkbox-custom">--}}
{{--											<input class="b-checkbox-custom__input" type="checkbox" id="room_0" name="studio" value="1"/>--}}
{{--											<label class="b-checkbox-custom__label" for="room_0">Студия--}}
{{--											</label>--}}
{{--										</div>--}}
{{--									@endif--}}
{{--									@if($filtersData['rooms'])--}}
{{--										@foreach($filtersData['rooms'] as $room)--}}
{{--											<div class="b-checkbox-custom">--}}
{{--												<input class="b-checkbox-custom__input" type="checkbox" id="room_{{ $room }}" name="rooms[]" value="{{ $room }}"/>--}}
{{--												<label class="b-checkbox-custom__label" for="room_{{ $room }}">{{ $room }}</label>--}}
{{--											</div>--}}
{{--										@endforeach--}}
{{--									@endif--}}
{{--								</div>--}}
{{--							@endif--}}
{{--						</div>--}}
{{--						@if($filtersData['decorations']->isNotEmpty())--}}
{{--							<div class="b-form__col">--}}
{{--								<label class="b-label">Отделка</label>--}}
{{--								<select class="b-select b-select_custom" name="decoration_id">--}}
{{--									<option value="0">Не имеет значения</option>--}}
{{--									@foreach($filtersData['decorations'] as $decoration)--}}
{{--										<option value="{{ $decoration->id }}">{{ $decoration->title }}</option>--}}
{{--									@endforeach--}}
{{--								</select>--}}
{{--							</div>--}}
{{--						@endif--}}
{{--						<div class="b-form__col">--}}
{{--							<label class="b-label">Площадь, м.кв.</label>--}}
{{--							<div class="b-range" data-min="{{ $filtersData['square']['min'] }}" data-max="{{ $filtersData['square']['max'] }}" data-min-start="{{ $filtersData['square']['min'] }}" data-max-start="{{ $filtersData['square']['max'] }}" data-range="true">--}}
{{--								<div data-range-slide="true"></div>--}}
{{--								<div class="b-range__content">--}}
{{--									<div class="b-range__label">--}}
{{--										<input class="b-input" data-range="input_1" data-default="0" readonly="readonly" type="text" name="square_min"/>--}}
{{--										<span class="b-range__text" data-range="text_1">{{ $filtersData['square']['min'] }}</span>--}}
{{--									</div>--}}
{{--									<div class="b-range__label">--}}
{{--										<input class="b-input" data-range="input_2"  data-default="1000" readonly="readonly" type="text" name="square_max"/>--}}
{{--										<span class="b-range__text" data-range="text_2">{{ $filtersData['square']['max'] }}</span>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						--}}
{{--						<div class="b-form__col">--}}
{{--							<label class="b-label">Стоимость квартиры</label>--}}
{{--							<div class="b-range" data-min="{{ $filtersData['price']['min'] }}" data-max="{{ $filtersData['price']['max'] }}" data-min-start="{{ $filtersData['price']['min'] }}" data-max-start="{{ $filtersData['price']['max'] }}" data-range="true">--}}
{{--								<div data-range-slide="true"></div>--}}
{{--								<div class="b-range__content">--}}
{{--									<div class="b-range__label">--}}
{{--										<input class="b-input" data-range="input_1" data-default="{{ $filtersData['price']['min'] }}" readonly="readonly" type="text" name="price_min"/>--}}
{{--										<span class="b-range__text" data-range="text_1">{{ number_format($filtersData['price']['min'], 0, '.', ',') }}</span>--}}
{{--									</div>--}}
{{--									<div class="b-range__label">--}}
{{--										<input class="b-input" data-range="input_2" data-default="{{ $filtersData['price']['max'] }}" readonly="readonly" type="text" name="price_max"/>--}}
{{--										<span class="b-range__text" data-range="text_2">{{ number_format($filtersData['price']['max'], 0, '.', ',') }}</span>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--					</div>--}}
{{--					<div class="b-btns-row b-s-filter__btns">--}}
{{--						<button class="b-btn b-btn_lg b-btn_transparent b-btn_lg-pad js-apartment-type-form-reset" type="reset">Сбросить</button>--}}
{{--						<button class="b-btn b-btn_lg b-btn_dust b-btn_lg-pad snow-bg snow-top-first" type="submit">Смотреть варианты</button>--}}
{{--					</div>--}}
{{--					<input type="hidden" name="special_offer" value="0">--}}
{{--					<input type="hidden" name="sort_field" value="">--}}
{{--					<input type="hidden" name="sort_order" value="">--}}
{{--				</form>--}}
{{--				<div class="b-tags">--}}
{{--					<span class="b-title-5 b-tags__title">Сортировать по </span>--}}
{{--					<div class="b-tags__list">--}}
{{--						<a class="b-tag b-tags__tag sorts-selector js-apartments-sort" data-field="price" data-sort="asc">Цене</a>--}}
{{--						<a class="b-tag b-tags__tag sorts-selector js-apartments-sort" data-field="square" data-sort="asc">Площади</a>--}}
{{--						<a class="b-tag b-tags__tag js-special-sort-filter">Спец. предложению</a>--}}
{{--					</div>--}}
{{--				</div>--}}
{{--					--}}
{{--				<div class="b-housing-list">--}}
{{--					@foreach($apartments as $apartment)--}}
{{--						@include('index2024.apartments.card')--}}
{{--					@endforeach--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		</section>--}}
{{--		@prepend('scripts')--}}
{{--			<script>--}}
{{--				var filterDataJson = JSON.parse(@json($filtersData['filterDataJson']));--}}
{{--			</script>--}}
{{--		@endprepend--}}
{{--	@endif--}}

	@include('index2024.partials.callback')
	@include('index2024.partials.purchase_terms', ['purchaseTerms' => $page->purchaseTerms()->active()->get()])
	@if($otherApartmentTypes->isNotEmpty())
		<section class="b-variants overflow-h">
			<div class="l-container-fix">
				<span class="b-label-title b-label-title_dust"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
				<span>Разнообразие вариантов</span></span>
				<span class="b-title-2 b-title-2_content text-dust">Другие <br>
					<span class="text-dark-gray">уникальные форматы</span>
				</span>
				<div class="b-offer-carousel">
					<div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
						@foreach($otherApartmentTypes as $apartmentType)
							<div>
								@include('index2024.apartment-types.card')
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</section>
	@endif
	@if(optional($page->custom_attributes)->house_title)
		<section class="b-s-tour-more"
			@if($page->houseImage)
				style="background-image: url({{ optional($page->houseImage)->getUrl('index') }})"
			@endif
		>
			<div class="l-container-fix b-s-tour-more__container">
				<span class="b-title-big-2 b-s-tour-more__title">{{ optional($page->custom_attributes)->house_title }}</span>
				@if(optional($page->custom_attributes)->house_link)
					<a class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" href="{{ optional($page->custom_attributes)->house_link }}">
						<span>Перейти к описанию дома</span>
					</a>
				@endif
			</div>
		</section>
	@endif
@endsection
