@extends('index2024.layouts.layout', ['body_class' => 'p-housing-types p-apartment-'.$apartment->id])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('apartments.show', $apartment) }}
		<div class="b-product__head">
			<h1 class="b-title-big-2 b-title-big-2 text-dark-gray">
				{{ $apartment->title }}
			</h1>
			<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-product__btn-circle">
				<svg class="icon icon-scroll ">
					<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
				</svg>
			</div>
		</div>

		<div class="b-product__grid">
			<div class="b-product__left">
				@if($apartment->compassImage)
					<img class="b-compass b-product__compass" src="{{ optional($apartment->compassImage)->getUrl('compass') }}">
				@elseif( $floor->compassImage)
					<img class="b-compass b-product__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}">
				@endif
				@if($apartment->statusData())
					<span class="b-label-title b-label-title_dark-gray b-label-title_md b-product__label">{{ $apartment->statusData()->title }}</span>
				@endif
				<!--<a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__btn" href="{{ optional($apartment->image)->getUrl('index') }}" download>
					<svg class="icon icon-download ">
						<use xlink:href="/assets/index2024/img/sprite.svg?3#download"></use>
					</svg>
					<span class="b-btn-circle__hidden">Скачать планировку</span>
				</a>-->
				<a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->image)->getUrl('') }}" data-fancybox="gallery">
					<svg class="icon icon-loupe ">
						<use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
					</svg>
				</a>
				<a href="{{ optional($apartment->compareImage)->getUrl('') }}" data-fancybox="gallery" style="display: none;"></a>
				<div class="b-before-after beer-slider" data-before-after="true">
					<img class="b-before-after__img" src="{{ optional($apartment->image)->getUrl('index') }}" alt="" />
					<div class="b-before-after__reveal beer-reveal">
						<img class="b-before-after__img" src="{{ optional($apartment->compareImage)->getUrl('index') }}" alt="" />
					</div>
				</div>
			</div>
			<div class="b-product__right">
				<table class="b-product-table">
					@if($apartment->square_value)
						<tr>
							<td>
								<span>Площадь, м.кв.</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $apartment->square_value }}</span>
							</td>
						</tr>
					@endif
					@if($apartment->rooms)
						<tr>
							<td>
								<span>Комнаты</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $apartment->rooms }}</span>
							</td>
						</tr>
					@endif
					@if($floor->floor_number)
						<tr>
							<td>
								<span>Этаж</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $floor->floor_number }}</span>
							</td>
						</tr>
					@endif
					@if($floor->entrance_number)
						<tr>
							<td>
								<span>Подъезд</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $floor->entrance_number }}</span>
							</td>
						</tr>
					@endif
					@if($houseType)
						<tr>
							<td>
								<span>Дом</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $houseType->title }}</span>
							</td>
						</tr>
					@endif
									@if(optional($apartment->custom_attributes)->pantry)
											 <tr>
													 <td>
															 <span>Кладовая</span>
													 </td>
													 <td>
															 <span class="b-title-4 text-dark-gray">{{ optional($apartment->custom_attributes)->pantry }} м²</span>
													 </td>
											 </tr>
									@endif
					@if($apartment->apartmentDecorations->isNotEmpty())
						<tr>
							<td>
								<span>Отделка</span>
							</td>
							<td>
								@foreach($apartment->apartmentDecorations as $apartmentDecoration)
									<a class="b-btn b-title-4 text-l-green" href="#apartmentDecorations_{{ $apartmentDecoration->id }}" data-anchor="true">
										<sapn>{{ $apartmentDecoration->title }}</sapn>
										<svg class="icon icon-arrow-down ">
											<use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
										</svg>
									</a>
								@endforeach
							</td>
						</tr>
					@endif
					@if($apartment->apartmentTypes->isNotEmpty())
						<tr>
							<td>
								<span>Особенности</span>
							</td>
							<td>
								@foreach($apartment->apartmentTypes as $apartmentType)
									@if($apartmentType->is_show_block)
										<a class="b-btn b-title-4 text-l-green" href="#apartmentTypes" data-anchor="true">
											<sapn>{{ $apartmentType->title }}</sapn>
											<svg class="icon icon-arrow-down ">
												<use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
											</svg>
										</a>
									@else
										<sapn class="b-title-4 text-dark-gray">{{ $apartmentType->title }}</sapn>
									@endif
								@endforeach
							</td>
						</tr>
					@endif

					@if($apartment->windowView)
					<tr>
						<td>
							<span>Вид из окон</span>
						</td>
						<td>
							<sapn class="b-title-4 text-dark-gray">{{ $apartment->windowView->title }}</sapn>
						</td>
					</tr>
					@endif

					@if(optional($apartment->custom_attributes)->special_offer)
						<tr>
							<td>
								<span>Акция</span>
							</td>
							<td>
								{{ optional($apartment->custom_attributes)->special_offer }}
							</td>
						</tr>
					@endif
					@if($apartment->completion_term_label)
						<tr>
							<td>
								<span>Срок сдачи</span>
							</td>
							<td>
								<span class="b-title-4 text-dark-gray">{{ $apartment->completion_term_label }} </span>
							</td>
						</tr>
					@endif
				</table>

				<div class="b-product__booklet">
					<a class="b-btn b-btn_lg b-btn_full b-btn_beige" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" style="margin-top:8px;" download>
						<svg class="icon icon-download ">
							<use xlink:href="/assets/index2024/img/sprite.svg?3#download"></use>
						</svg>	
						<span>Скачать буклет</span>
					</a>
				</div>
				@if($apartment->cellarImage)
				<div class="b-product__row">
					<img class="b-product__img" src="{{ optional($apartment->cellarImage)->getUrl('preview') }}" alt="" role="presentation"/>
					<span class="b-product__basement-label">Планировка <br class="transfer"> погреба</span>
					<a class="b-btn b-btn_lg b-btn_transparent" href="{{ optional($apartment->cellarImage)->getUrl('') }}" data-fancybox="transfer" data-caption="Планировка погреба">
						<span>Смотреть</span>
						<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
					</a>
        		</div>
				@endif
			</div>
		</div>
	</div>
	@if($apartment->status != 2 && $apartment->status != 5)
		<section class="b-s-product-widget" data-product-widget="ture">
			<div class="b-s-product-widget__scroll">
				<div class="l-container-fix-r">
					<div class="b-product-widget">
						@if($apartment->priceMUsd > 0 || $apartment->priceMByn > 0)
							<div class="b-product-widget__row">
								<div class="b-product-widget__row-l">
									<span class="b-title-5 b-product-widget__title">Метр квадратный*</span>
								</div>
								<div class="b-product-widget__row-r">
									<p class="b-price text-beige b-product-widget__price">byn {{ number_format($apartment->priceMByn, 0,'.', ' ') }}</p>
									<p class="b-price b-price_lg b-product-widget__price">$ {{ number_format($apartment->priceMUsd, 0,'.', ' ') }}</p>
								</div>
							</div>
						@endif
						@if($apartment->priceUsd > 0 || $apartment->priceByn > 0)
							<div class="b-product-widget__row">
								<div class="b-product-widget__row-l">
									<span class="b-title-5 b-product-widget__title">Стоимость квартиры*</span>
								</div>
								<div class="b-product-widget__row-r">
									<p class="b-price text-beige b-product-widget__price">byn {{ number_format($apartment->priceByn, 0,'.', ' ') }}</p>
									<p class="b-price b-price_lg b-product-widget__price">$ {{ number_format($apartment->priceUsd, 0,'.', ' ') }}</p>
								</div>
							</div>
						@endif
						<a class="b-btn b-btn_brand b-btn_lg b-product-widget__btn im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма консультации (квартира)">Записаться на консультацию</a>
					</div>
				</div>
			</div>
		</section>
	@endif
	@if($floor)
		<section class="b-section">
			<div class="l-container-fix-r">
				<table class="b-floor-plan">
					<tr>
						<td>
							<span class="text-beige">* Цены указаны в у.е. ориентировочно. <br/> Расчет производится в белорусских рублях по курсу Нацбанка.</span>
						</td>
						<td>
							<div class="b-floor-plan__row">
								<img class="b-floor-plan__img" src="{{ optional($floor->image)->getUrl('plan') }}" alt="" role="presentation"/>
								<span class="b-title-5 b-floor-plan__title">План этажа</span>
								<a class="b-btn b-btn_lg b-btn_transparent" href="{{ $floor->href }}">
									<span>Смотреть</span>
									<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
								</a>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</section>
	@endif

	@php
		$slides = $apartment->sliderImages->isNotEmpty() ? $apartment->sliderImages : $houseType->sliderImages
	@endphp

	@if($slides->isNotEmpty())
		<section class="b-s-presintation cut-line-top ">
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
					@foreach($slides as $index => $image)
						<div>
							<div class="b-s-presintation__img-wrap">
								<img class="b-s-presintation__img b-s-presintation__img_center" src="{{ $image->getUrl('index')}}" />
								<a class="b-s-presintation__mob-loupe im-popup-link" data-id="house_gallery_apart" data-to-slide="{{ $index }}">
							<span class="b-btn b-btn_round-lg b-btn_transparent-beige">
								<img src="/assets/index2024/img/loupe.svg">
							</span>
								</a>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</section>
		<div class="im-popups">
			<div class="im-popup im-popup_full" id="house_gallery_apart" data-close-popup="true" data-static="true">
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
									@foreach($slides as $image)
										<div>
											<div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
												<img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="{{ $image->getUrl('index')}}" />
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
	<section class="b-s-house-info">
		@if(optional($houseType->custom_attributes)->content_short)
			<div class="b-s-house-info__top l-container-fix">
				<div class="b-s-house-info__text">
					{!! optional($houseType->custom_attributes)->content_short !!}
				</div>
			</div>
		@endif

		<div class="l-container-fix-r">
			@if(optional($apartment->custom_attributes)->stats->isNotEmpty())
				<div class="b-s-house-info__table">
					<table>
						<tr>
							@foreach($apartment->custom_attributes->stats as $stat)
								<td>
									<span class="b-title-big-1 text-dust mb-8">
										{{ $stat['value'] ?? '' }} <span class="text-md text-uppercase">{{ $stat['postfix'] ?? '' }}</span>
									</span>
									@if($stat['title'])
										<span class="b-title-4 text-dust-beige">{{ $stat['title'] }}</span>
									@endif
								</td>
							@endforeach
						</tr>
					</table>
				</div>
			@endif


{{--			@if(optional($apartment->custom_attributes)->content)--}}
{{--				<div class="b-s-house-info__text-column">--}}
{{--					{!! optional($apartment->custom_attributes)->content !!}--}}
{{--				</div>--}}
{{--			@elseif(optional($houseType->custom_attributes)->content)--}}
{{--				<div class="b-s-house-info__text-column">--}}
{{--					{!!  optional($houseType->custom_attributes)->content !!}--}}
{{--				</div>--}}
{{--			@endif--}}
			@php
				$content = optional($apartment->custom_attributes)->content;
				if(!$content) $content = optional($houseType->custom_attributes)->content;
			@endphp
			@if($content)
				@if(optional($houseType->custom_attributes)->content_without_columns)
					<div class="b-s-territory__text classic-text">
						{!! $content !!}
					</div>
				@else
					<div class="b-s-house-info__text-column">
						{!! $content !!}
					</div>
				@endif
			@endif

			@if($apartment->apartmentDecorations->isNotEmpty())
				@foreach($apartment->apartmentDecorations as $apartmentDecoration)
				<section class="b-s-house-info">
					<span class="b-label-title b-label-title_beige" id="apartmentDecorations_{{ $apartmentDecoration->id }}">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Отделка </span></span>
					<div class="b-s-house-info__slide">
						<span class="b-title-big-3 text-dark-gray mb-32">{{ $apartmentDecoration->title }}</span>
						{!! $apartmentDecoration->content !!}
					</div>
				</section>
				@endforeach
			@endif
		</div>
	</section>
	@if($apartment->apartmentExtras->isNotEmpty())
		<section class="b-s-additionally cut-line-top-left cut-line-bottom">
			<div class="l-container-fix-r">
				<span class="b-label-title b-label-title_beige" id="terrace">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Дополнительно </span>
				</span>
				<span class="b-title-big-2 b-title-big-2_content-md text-dust-beige">
					<span>Полный комплект <br> </span>
					<span class="text-dust">для комфортной <br> жизни</span>
				</span>
				<div class="b-stock__grid b-s-additionally__grid">
					@foreach($apartment->apartmentExtras as $extra)
						<article class="b-card-offer b-card-offer_second">
							<div class="b-card-offer__bg" style="background-image: url({{ optional($extra->mainImage)->getUrl('card') }});"></div>
							<span class="b-card-offer__status">не входит в стоимость квартиры</span>
							@if($extra->slug)
								<a class="b-card-offer__layout-link" href="{{ $extra->slug }}"></a>
							@endif
							<div class="b-card-offer__content">
								<div class="b-card-offer__bottom">
									<span class="b-title-2 b-card-offer__title b-card-offer__title b-card-offer__title_lg">{{ $extra->title }}</span>
									<div class="b-card-offer__text">
										@if($extra->short_content)
											<p>{{ $extra->short_content }}</p>
										@endif
										<span class="b-card-offer__label">
											<svg class="icon icon-warning ">
												<use xlink:href="/assets/index2024/img/sprite.svg?4#warning"></use>
											</svg>
											<span>Обязательная покупка при приобретении квартиры</span>
										</span>
									</div>
								</div>
							</div>
						</article>
					@endforeach
				</div>
			</div>
		</section>
	@endif
	@if($apartment->apartmentTypes->isNotEmpty())
		@foreach($apartment->apartmentTypes as $apartmentType)
			@if($apartmentType->is_show_block)
				<section class="b-s-territory b-s-territory_terraces">
					<div class="b-s-territory__bottom">
						<div class="l-container-fix-r">
							<span class="b-label-title b-label-title_beige" id="apartmentTypes">
							<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
							<span>преимущества </span></span>
							<span class="b-title-big-3 b-title-big-3_content text-dark-gray">{{ $apartmentType->title }} – это</span>
							@if(optional($apartmentType->custom_attributes)->advantages->isNotEmpty())
								<div class="b-s-territory__list-desc">
									@foreach(optional($apartmentType->custom_attributes)->advantages as $advantage)
										<div class="b-desc-row">
											<span class="b-desc-row__title">{{ $advantage['short_content'] ?? '' }} </span>
											<div class="b-desc-row__text">
												<p>{{ $advantage['content'] ?? '' }}</p>
											</div>
										</div>
									@endforeach
								</div>
							@endif
							@if($apartmentType->galleryImages)
								<div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000">
									@php
										$arr = [];

										foreach ($apartmentType->galleryImages as $key => $image) {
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
			@endif
		@endforeach
	@endif

	@include('index2024.partials.purchase_terms')

	@if($sameApartments->isNotEmpty())
		<section class="b-s-housing-list">
			<div class="l-container-fix-r">
				<span class="b-label-title b-label-title_dust"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Наши предложения</span></span>
				<span class="b-title-big-2 b-title-big-2_content text-dust">Похожие <br><span class="text-dark-gray">квартиры </span></span>
				<div class="b-housing-list flex-wrap">
					@foreach($sameApartments as $sameApartment)
						@include('index2024.apartments.card', ['apartment' => $sameApartment])
					@endforeach
				</div>
				<a class="b-btn b-btn_lg b-btn_transparent" href="{{ $houseType->href }}">
					<span>Смотреть все предложения</span>
					<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
				</a>
			</div>
		</section>
	@endif
	@include('index2024.partials.bottom_house_type')
@endsection
