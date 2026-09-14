@extends('index2024.layouts.layout', ['body_class' => 'p-housing-types'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('realty-type.show', $realtyType) }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">
			{{ $realtyType->title }}
		</h1>
	</div>
	<section class="b-s-presintation">
		{{--@include('index2024.partials.top_slider', ['images' => $realtyType->sliderImages])--}}
		
		@php
			$images = $realtyType->sliderImages;
			$mobileImages = $realtyType->mobileSliderImages;
			$mobileVisible = 0;
			if($images->count() == $mobileImages->count()){
				$mobileVisible = 1;
			}
		@endphp

		@if($images->isNotEmpty())
			<div class="b-s-presintation__slider-wrap">
				<div class="b-quantity b-s-presintation__quantity" data-quantity-presintation="true">
					<span class="b-quantity__current" data-current="true"> </span>
					<span class="b-quantity__total" data-total="true"> </span>
				</div>
				<div class="b-nav-slider" data-presintation-nav="true">
					<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
						<img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
					</button>
					<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
						<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
					</button>
				</div>
				<div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000">
					@foreach($images as $index => $image)
						<div>
							<div class="b-s-presintation__img-wrap">
								<img class="b-s-presintation__img b-s-presintation__img_center visible-tablet" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" src="{{ $image->getUrl('index') }}" />
								@if($mobileVisible)
									<img class="b-s-presintation__img b-s-presintation__img_crop visible-mobile" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" src="{{ $mobileImages[$index]->getUrl('card') }}" />
								@else
									<img class="b-s-presintation__img b-s-presintation__img_crop visible-mobile" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" src="{{ $image->getUrl('index') }}" />
								@endif

								<a class="b-s-presintation__mob-loupe im-popup-link" data-id="house_gallery" data-to-slide="{{ $index }}">
									<span class="b-btn b-btn_round-lg b-btn_transparent-beige">
										<img src="/assets/index2024/img/loupe.svg">
									</span>
								</a>
							</div>
						</div>
					@endforeach
				</div>
			</div>
			<div class="im-popups">
				<div class="im-popup im-popup_full" id="house_gallery" data-close-popup="true" data-static="true">
					<div class="im-popup-inside">
						<div class="b-popup b-popup_no-pads b-popup_transparent">
							<a class="b-popup__close">&#10008;</a>
							<section class="b-s-presintation mb-none">
								<div class="b-s-presintation__slider-wrap">
									<div class="b-quantity b-s-presintation__quantity b-s-presintation__quantity_popup" data-quantity-presintation="true"><span class="b-quantity__current" data-current="true"></span><span class="b-quantity__total" data-total="true"></span>
									</div>
									<div class="b-nav-slider" data-presintation-nav="true">
										<button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
											<img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
										</button>
										<button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
											<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
										</button>
									</div>
									<div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="15000" data-touch-drag-no="true">
										@foreach($images as $image)
										<div>
											<div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
												<img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" loading="lazy" src="{{ $image->getUrl('index')}}" />
											</div>
										</div>
										@endforeach
									</div>
									<div class="b-animated-arrows b-s-presintation__arrows b-s-presintation__arrows_popup">
										<span class="b-btn b-btn_round-md b-btn_transparent-beige">
											<img src="/assets/index2024/img/arr-l-dust.svg">
										</span>
										<span class="b-animated-arrows__sep"></span>
										<span class="b-btn b-btn_round-md b-btn_transparent-beige">
											<img src="/assets/index2024/img/arr-r-dust.svg">
										</span>
									</div>
								</div>
							</section>
						</div>
					</div>
				</div>
			</div>
		@endif


		<div class="l-container-fix-r b-s-presintation__bottom">
			<table class="b-s-presintation__table">
				<tr>
					<td>
						@if($realtyType->custom_attributes->content_title)
							<span class="b-title-4 b-title-4_content-sm text-dust">{!! nl2br($realtyType->custom_attributes->content_title) !!}</span>
						@endif
						@if($realtyType->custom_attributes->button_href_3d)
							<a class="b-btn b-btn_transparent b-btn_lg" href="{{ $realtyType->custom_attributes->button_href_3d }}" target="_blank">{{ $realtyType->custom_attributes->button_title_3d ? $realtyType->custom_attributes->button_title_3d : '3D-тур' }}</a>
						@endif
					</td>
					<td class="color-black">
						{!! $realtyType->custom_attributes->content !!}
					</td>
				</tr>
			</table>
		</div>
	</section>

							<div class="l-container-fix-c" style="margin-bottom:96px;">
							<div class="b-personal-selection">
								<div class="b-personal-selection__left">
									<svg class="icon icon-user ">
										<use xlink:href="/img/sprite.svg#user"></use>
									</svg>
									<p>Закажите персональный подбор недвижимости</p>
								</div>
								<a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link snow-bg snow-top-first"
								   data-href="{{ route('index.popup', 'selection') }}"
								   data-form_name="Форма персональный подбор">Персональный подбор</a>
							</div>
						</div>

	<section class="b-s-choose-housing overflow-h" data-tabs="true">
		@php( $showListFirst = $realtyType->custom_attributes->show_list_first)
		<div class="l-container-base">
			<div class="b-s-choose-housing__top">
				<span class="b-label-title b-label-title_dust"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Забота о комфорте		</span></span>
				@if($realtyType->id == 9)
					<span class="b-title-3 text-dark-gray b-s-choose-housing__title">Выберите свою урбан-виллу</span>
				@else
					<span class="b-title-3 text-dark-gray b-s-choose-housing__title">Выберите свой {{ $realtyType->custom_attributes->title_singular ?? $realtyType->title }}</span>
				@endif
				<div class="b-nav-tab">
					<a class="b-btn b-btn_md b-nav-tab__btn {{ $showListFirst ? 'js-act' : '' }}" data-tab-link="house_list">
						<svg class="icon icon-list ">
							<use xlink:href="/assets/index2024/img/sprite.svg#list"></use>
						</svg>
						<span>Из списка</span>
					</a>
					<a class="b-btn b-btn_md b-nav-tab__btn {{ $showListFirst ? '' : 'js-act' }}" data-tab-link="house_map">
						<svg class="icon icon-map ">
							<use xlink:href="/assets/index2024/img/sprite.svg#map"></use>
						</svg>
						<span>На карте</span>
					</a>
				</div>
			</div>
			<div class="b-tabs__content b-s-choose-housing__list-house {{ $showListFirst ? 'js-act' : '' }}" data-tab-content="house_list">
				@if($realtyType->housTypes)
					@if(false)
					<!--	<form class="b-form b-form_content js-house-type-form">
							<div class="b-form__grid b-s-filter__grid">
								<div class="b-form__col">
									<label class="b-label">Цена за кв.м. $</label>
									<div class="b-range" data-min="{{ $filtersData['priceM']['min'] }}" data-max="{{ $filtersData['priceM']['max'] }}" data-min-start="{{ $filtersData['priceM']['min'] }}" data-max-start="{{ $filtersData['priceM']['max'] }}" data-range="true">
										<div data-range-slide="true"></div>
										<div class="b-range__content">
											<div class="b-range__label">
												<input class="b-input" data-range="input_1" name="price_m_min" data-default="{{ $filtersData['priceM']['min'] }}" readonly="readonly" type="text"/>
												<span class="b-range__text" data-range="text_1">{{ $filtersData['priceM']['min'] }}</span>
											</div>
											<div class="b-range__label">
												<input class="b-input" data-range="input_2" name="price_m_max" data-default="{{ $filtersData['priceM']['max'] }}" readonly="readonly" type="text"/>
												<span class="b-range__text" data-range="text_2">{{ $filtersData['priceM']['max'] }}</span>
											</div>
										</div>
									</div>
								</div>
								<div class="b-form__col">
									<label class="b-label">Стоимость квартиры $</label>
									<div class="b-range" data-min="{{ $filtersData['price']['min'] }}" data-max="{{ $filtersData['price']['max'] }}" data-min-start="{{ $filtersData['price']['min'] }}" data-max-start="{{ $filtersData['price']['max'] }}" data-range="true">
										<div data-range-slide="true"></div>
										<div class="b-range__content">
											<div class="b-range__label">
												<input class="b-input" data-range="input_1" name="price_min" data-default="{{ $filtersData['price']['min'] }}" readonly="readonly" type="text"/>
												<span class="b-range__text" data-range="text_1">{{ $filtersData['price']['min'] }}</span>
											</div>
											<div class="b-range__label">
												<input class="b-input" data-range="input_2" name="price_max" data-default="{{ $filtersData['price']['max'] }}" readonly="readonly" type="text"/>
												<span class="b-range__text" data-range="text_2">{{ $filtersData['price']['max'] }}</span>
											</div>
										</div>
									</div>
								</div>
								@if($filtersData['decorations']->isNotEmpty())
{{--									<div class="b-form__col">--}}
{{--										<label class="b-label">Отделка</label>--}}
{{--										<select class="b-select b-select_custom" name="decoration_id">--}}
{{--											<option value="0">Не имеет значения</option>--}}
{{--											@foreach($filtersData['decorations'] as $decoration)--}}
{{--												<option value="{{ $decoration->id }}">{{ $decoration->title }}</option>--}}
{{--											@endforeach--}}
{{--										</select>--}}
{{--									</div>--}}
									<div class="b-form__col">
										<label class="b-label">Отделка</label>
										<div class="b-row-checkboxes gap-4">
											@foreach($filtersData['decorations'] as $decoration)
												<div class="b-checkbox-custom">
													<input class="b-checkbox-custom__input" type="checkbox" id="decoration_{{ $decoration->id }}" name="decorations[]" value="{{ $decoration->id }}">
													<label class="b-checkbox-custom__label" for="decoration_{{ $decoration->id }}">{{ $decoration->title }}</label>
												</div>
											@endforeach
										</div>
									</div>
								@endif
								@if($filtersData['types']->isNotEmpty())
{{--									<div class="b-form__col">--}}
{{--										<label class="b-label">Особенности</label>--}}
{{--										<select class="b-select b-select_custom" name="type_id">--}}
{{--											<option value="0">Не имеет значения</option>--}}
{{--											@foreach($filtersData['types'] as $type)--}}
{{--												<option value="{{ $type->id }}">{{ $type->title }}</option>--}}
{{--											@endforeach--}}
{{--										</select>--}}
{{--									</div>--}}
									<div class="b-form__col">
										<label class="b-label">Дополнительно</label>
										<div class="b-row-checkboxes gap-4">
											@foreach($filtersData['types'] as $type)
												<div class="b-checkbox-custom">
													<input class="b-checkbox-custom__input" type="checkbox" id="type_{{ $type->id }}" name="types[]" value="{{ $type->id }}">
													<label class="b-checkbox-custom__label" for="type_{{ $type->id }}">{{ $type->title }}</label>
												</div>
											@endforeach
										</div>
									</div>
								@endif
							</div>
							<div class="b-btns-row b-s-filter__btns">
								<button class="b-btn b-btn_lg b-btn_transparent b-s-filter__btn js-house-type-form-reset" type="reset">Сбросить</button>
								<button class="b-btn b-btn_lg b-btn_dust b-s-filter__btn snow-bg snow-top-second" type="submit">
									Смотреть варианты
								</button>
							</div>
						</form> -->
					@endif
					
					<div class="b-s-choose-housing__list">
						@foreach($realtyType->housTypes as $houseType)
							@php($availableApartmentsCount = (int) $houseType->getAttribute('available_apartments_count'))
							@php($availableMinPriceM = (float) $houseType->getAttribute('available_min_price_m'))
							@php($quarterTitle = optional($houseType->quarters->first())->shortTitle)
							@php($mainImage = $houseType->images->firstWhere('type', 'main'))
							<a class="b-card-house" href="{{ $houseType->href }}" data-id="{{ $houseType->id }}">
								<span class="b-card-house__img-wrap">
								<img class="b-card-house__img" loading="lazy" src="{{ optional($mainImage)->getUrl('card') }}" alt="" role="presentation"/></span>
								<span class="b-card-house__body">
									<span class="b-card-house__top">
										<span class="b-title-3 b-card-house__title">{{ $houseType->title }}</span>
										@if(!$realtyType->no_apartments)
										@if($availableMinPriceM > 0)
												<span class="b-label-title b-label-title_beige b-label-title_sm">
												@if(is_numeric($availableMinPriceM))
															от {{ number_format($availableMinPriceM, 0,'',' ') }}$/М.КВ
													@else
														{{ $availableMinPriceM }}
													@endif
												</span>
											@endif
										@elseif(optional($houseType->custom_attributes)->promo)
											<span class="b-label-title b-label-title_beige b-label-title_sm">{{ optional($houseType->custom_attributes)->promo }}</span>
										@endif
									</span>
									<span class="b-info-house">
									@if($quarterTitle)
											<span class="b-info-house__item">
												<span class="text-l-base">Квартал:</span>
											<span>{{ str_replace('Квартал', '', $quarterTitle) }}</span>
											</span>
										@endif
										@if(optional($houseType->custom_attributes)->finish_date_str)
											<span class="b-info-house__item">
												<span class="text-l-base">Дата сдачи:</span>
												<span>{{ $houseType->custom_attributes->finish_date_str }}</span>
											</span>
										@endif
										@if(!$realtyType->no_apartments)
										@if($availableApartmentsCount > 0)
												<span class="b-info-house__item">
													<span class="text-l-base">Доступно:</span>
													<span>{{ $availableApartmentsCount }} {{ plural(['квартира', 'квартиры', 'квартир'], $availableApartmentsCount) }}</span>
												</span>
											@else
												<span class="b-info-house__item">
													<span class="text-l-base">Доступно:</span>
													<span>Нет доступных квартир</span>
												</span>
											@endif
										@elseif(optional($houseType->custom_attributes)->additionally)
											<span class="b-info-house__item">
												<span class="text-l-base">Дополнительно:</span>
												<span>{{ optional($houseType->custom_attributes)->additionally }}</span>
											</span>
										@endif
									</span>
									<span class="b-btn b-btn_lg b-btn_transparent b-card-house__btn">
										<span>Смотреть</span>
										<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" />
									</span>
								</span>
							</a>
						@endforeach
					</div>
				@endif
			</div>

		</div>
		<div class="b-tabs__content b-s-choose-housing__map {{ $showListFirst ? '' : 'js-act' }}" data-tab-content="house_map">
			<div class="b-s-choose-housing__map-img">
				@if(optional($realtyType->custom_attributes)->map_notif_title)
					<div class="b-modal-info b-s-choose-housing__modal-info">
						<span class="b-modal-info__title">{!! $realtyType->custom_attributes->map_notif_title !!}</span>
						<div class="b-modal-info__row">
							<div class="b-modal-info__left">
								@if(optional($realtyType->custom_attributes)->map_notif_content)
									{!! $realtyType->custom_attributes->map_notif_content !!}
								@endif
							</div>
							<div class="b-modal-info__right">
								@if(optional($realtyType->custom_attributes)->map_notif_btn_title && optional($realtyType->custom_attributes)->map_notif_btn_link)
									<a class="b-btn b-btn_lg b-btn_dust b-btn_lg-pad b-modal-info__btn snow-bg snow-top-third" href="{{ $realtyType->custom_attributes->map_notif_btn_link }}">{{ $realtyType->custom_attributes->map_notif_btn_title }}</a>
								@endif
							</div>
						</div>
						<div class="b-modal-info__row">
							<div class="b-modal-info__left">
								<p>Оставьте заявку,
									<br>чтобы узнать первыми о старте продаж<br> и попасть в список pre-sale</p>
							</div>
							<div class="b-modal-info__right">
								<a class="b-btn b-btn_lg b-btn_brand b-btn_lg-pad b-modal-info__btn  im-popup-link snow-bg snow-top-first" href="{{ route('index.popup', 'callback') }}">Консультация</a>
							</div>
						</div>
					</div>
				@endif
				<div class="b-map-inner" id="map-inner" data-img-path="/assets/map"></div>
				<div class="custom-zoomist-zoomer">
					<button class="custom-zoomer-out" data-zoom-out="true">
						<svg class="icon icon-minus ">
							<use xlink:href="/assets/index2024/img/sprite.svg#minus"></use>
						</svg>
					</button>
					<button class="custom-zoomer-in" data-zoom-in="true">
						<svg class="icon icon-plus ">
							<use xlink:href="/assets/index2024/img/sprite.svg#plus"></use>
						</svg>
					</button>
				</div>
			</div>
		</div>
		@prepend('scripts')
			<script>
				var innerMapPoints = JSON.parse(@json($mapPointsDataJson));
			</script>
		@endprepend
	</section>
	@include('index2024.partials.territory', ['entity' => $realtyType])
	@if($realtyType->file)
		<section class="b-s-video cut-line-bottom-left">
			<video class="b-s-video__video" src="{{ $realtyType->file->url }}" autoplay="autoplay" muted="muted" playsinline="playsinline" loop="loop" type="video/mp4" preload="auto"></video>
			<div class="b-s-video__content">
				<div class="l-container-fix b-s-video__container">
					<a class="b-btn b-btn_play b-s-video__play" href="{{ $realtyType->file->url }}" data-fancybox="video"></a>
					@if(optional($realtyType->custom_attributes)->video_title)
						<span class="b-title-3 b-s-video__title">{!!  nl2br(($realtyType->custom_attributes)->video_title) !!}</span>
					@endif
				</div>
			</div>
		</section>
	@endif
	@include('index2024.partials.purchase_terms', ['purchaseTerms' => $realtyType->purchaseTerms()->active()->get()])
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection
