@extends('index.root')

@section('pageTitle', $apartment->showTitle)

@section('content')
	<section class="content-wrap content-wrap_pb">
		<div class="container">
			
			<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug]) }}" class="b-custom-link b-custom-link_lg">
				<img class="b-custom-link__arrow" src="/img/arr-back.svg"/>
				@if($floor->entrance_number && $floor->floor_number)
					<span>{{ $floor->entrance_number }} подъезд, {{ $floor->floor_number }} этаж</span>
				@else
					<span>{{ $floor->title }}</span>
				@endif
			</a>
			<div class="s-room">
				<h1 class="title"> {{ $apartment->showTitle }}</h1>
				<div class="room-block">
					<div class="room-block__col">
						@if($apartment->image)
							<div class="compare-slider-wrap">
								@if($apartment->compareImage)
									<a href="{{ optional($apartment->image)->getUrl('full') }}" data-fancybox class="compare-slider-wrap__link first ">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42" id="magnifier"><path fill-rule="evenodd" clip-rule="evenodd" d="M30 16c0 7.732-6.268 14-14 14S2 23.732 2 16 8.268 2 16 2s14 6.268 14 14zm-3.197 11.803A15.942 15.942 0 0 1 16 32C7.163 32 0 24.837 0 16S7.163 0 16 0s16 7.163 16 16c0 3.953-1.433 7.57-3.809 10.363l13.365 13.365-1.414 1.414-13.34-13.34zM15 17h-5v-2h5v-5h2v5h5v2h-5v5h-2v-5z"></path></svg>
									</a>
									<a href="{{ optional($apartment->compareImage)->getUrl('index') }}" data-fancybox class="compare-slider-wrap__link second">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42" id="magnifier"><path fill-rule="evenodd" clip-rule="evenodd" d="M30 16c0 7.732-6.268 14-14 14S2 23.732 2 16 8.268 2 16 2s14 6.268 14 14zm-3.197 11.803A15.942 15.942 0 0 1 16 32C7.163 32 0 24.837 0 16S7.163 0 16 0s16 7.163 16 16c0 3.953-1.433 7.57-3.809 10.363l13.365 13.365-1.414 1.414-13.34-13.34zM15 17h-5v-2h5v-5h2v5h5v2h-5v5h-2v-5z"></path></svg>
									</a>									
									<div class="js-compare-slider">
										<img src="{{ optional($apartment->image)->getUrl('index') }}"/>
										<img src="{{ optional($apartment->compareImage)->getUrl('index') }}"/>
									</div>
								@else
									<a href="{{ optional($apartment->image)->getUrl('full') }}" data-fancybox class="compare-slider-wrap__link active">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42" id="magnifier"><path fill-rule="evenodd" clip-rule="evenodd" d="M30 16c0 7.732-6.268 14-14 14S2 23.732 2 16 8.268 2 16 2s14 6.268 14 14zm-3.197 11.803A15.942 15.942 0 0 1 16 32C7.163 32 0 24.837 0 16S7.163 0 16 0s16 7.163 16 16c0 3.953-1.433 7.57-3.809 10.363l13.365 13.365-1.414 1.414-13.34-13.34zM15 17h-5v-2h5v-5h2v5h5v2h-5v5h-2v-5z"></path></svg>
									</a>
									<div class="compare-slider">
										<a href="{{ optional($apartment->image)->getUrl('full') }}" data-fancybox>
											<img src="{{ optional($apartment->image)->getUrl('index') }}"/>
										</a>
									</div>
								@endif
							</div>
							<div class="room-block__bottom room-block__bottom_between">
								<a href="{{ optional($apartment->image)->getUrl('index') }}" class="b-btn b-btn_transparent b-btn_md b-btn_sm-pad-mob b-btn_green-text" download>
									<img class="b-btn__icon b-btn__icon_mob-no-marg" src="/img/download.svg">
									<span class="d-none-mob">скачать планировку квартиры</span>
								</a>
								
{{--								<a href="#" class="b-btn b-btn_transparent b-btn_md b-btn_green-text">Подробнее</a>--}}
							</div>
							<div class="room-descriptions__item room-descriptions__item_single d-none-mob">
								<div class="room-descriptions__col-left">
									<div class="room-descriptions__col"><span class="room-descriptions__title">план этажа</span></div>
									<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug]) }}" class="b-btn b-btn_transparent b-btn_md room-descriptions__btn">план этажа</a>
								</div>
								<div class="room-descriptions__img-wrap">
									<img class="room-descriptions__img" src="https://zelgavan.by/imgproxy/IEDPORrnuxGcqVUIGM7An0nhXfEpfIQzZxxIouRhVbE/width:150/quality:90/dpr:1/height:0/czM6Ly96ZWxnYXZhbi9pbWFnZXMvZmxvb3IvcGovQm9udzdIZ0lzQzk5UXdLVC5wbmc.png">
								</div>								
							</div>
							@if(!empty($apartment->custom_attributes->plan_under_text))
								<div class="room-block__bottom room-block__bottom_between d-none-desktop">
									<div class="room-block__bottom_text">
										{!! $apartment->custom_attributes->plan_under_text !!}
									</div>
								</div>
							@endif

						@endif
					</div>
					<div class="room-block__col">
						<h3 class="room-block__title">{{ $apartment->title }}</h3>
						<div class="room-block__top-wrap">
							<div class="room-item__btns-wrap">
{{--								<span class="b-custom-btn b-custom-btn_white room-item__btn" data-tooltip="<span class='custom-tooltip__title custom-tooltip__title_sm'>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod</span>" data-tooltip-class="custom-tooltip custom-tooltip_sm" data-position="default">--}}
{{--									<span class="b-custom-btn__text">Квартира с отделкой</span>--}}
{{--									<span class="b-hint">?</span>--}}
{{--								</span>--}}
								@if($apartment->statusData())
									<span class="b-custom-btn {{ $apartment->statusData()->btn_class }} room-item__btn">
										<span class="b-custom-btn__text">{{ $apartment->statusData()->title }}</span>
									</span>
								@endif
							</div>
						</div>
						<div class="room-descriptions room-block__description">
							@if($apartment->square_value)
								<div class="room-descriptions__item">
									<span class="room-descriptions__title">площадь</span>
									<p class="room-descriptions__text">{{ $apartment->square_value }} м²</p>
								</div>
							@endif
							@if($apartment->rooms)
								<div class="room-descriptions__item">
									<span class="room-descriptions__title">комнат</span>
									<p class="room-descriptions__text">{{ $apartment->rooms }}</p>
								</div>
							@endif
							@if(!empty($houseType->custom_attributes->building_type))
								<div class="room-descriptions__item">
									<span class="room-descriptions__title">тип дома</span>
									<p class="room-descriptions__text">{{ $houseType->custom_attributes->building_type }}</p>
								</div>
							@endif
							<div class="room-descriptions__item">
								<span class="room-descriptions__title">дом</span>
								<p class="room-descriptions__text">{{ $houseType->title }}</p>
							</div>
							@if($floor->entrance_number)
								<div class="room-descriptions__item">
									<span class="room-descriptions__title">подъезд</span>
									<p class="room-descriptions__text">{{ $floor->entrance_number }}</p>
								</div>
							@endif
							@if($floor->floor_number)
								<div class="room-descriptions__item">
									<span class="room-descriptions__title">этаж</span>
									<p class="room-descriptions__text">{{ $floor->floor_number }}</p>
								</div>
							@endif
							@if($floor->image)
								<div class="room-descriptions__item room-descriptions__item_full d-none-desktop">
									<div class="room-descriptions__col">
										<span class="room-descriptions__title">план этажа</span>
										@if(!empty($apartment->custom_attributes->plan_text))
										<p class="room-descriptions__text">{{ $apartment->custom_attributes->plan_text }}</p>
										@endif
									</div>
									<div class="room-descriptions__img-wrap">
										<img class="room-descriptions__img" src="{{ optional($floor->image)->getUrl('plan') }}"/>
									</div>
									<div class="room-descriptions__content">
										<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug]) }}" class="b-btn b-btn_transparent b-btn_md room-descriptions__btn">план этажа</a>
									</div>
								</div>
							@endif
							@if(!$apartment->furnished)
								<div class="room-descriptions__item room-descriptions__item_row-text">
									<img src="{{ asset('assets/index/img/lamp.svg') }}">
									<span class="room-descriptions__item-row-title">без отделки </span>
								</div>
							@endif
							
							@if($apartment->status != 2 && $apartment->status != 5)
								@if($apartment->priceUsd > 0 || $apartment->priceByn > 0)
									<div class="room-descriptions__item room-descriptions__item_row-prices">
										@if($apartment->priceUsd > 0)
											<div class="room-descriptions__price-item">
												<div class="room-descriptions__price-icon-wrap"><img src="{{ asset('assets/index/img/price_usa.svg') }}" /></div>
												<span class="room-descriptions__price-title">{{ number_format($apartment->priceUsd, 0,'.',' ') }}&nbsp;$</span>
											</div>
										@endif
										@if($apartment->priceByn > 0)
											<div class="room-descriptions__price-item">
												<div class="room-descriptions__price-icon-wrap"><img src="{{ asset('assets/index/img/price_byn.svg') }}" /></div>
												<span class="room-descriptions__price-title">{{ number_format($apartment->priceByn, 0,'.',' ') }}&nbsp;BYN</span>
											</div>
										@endif
									</div>
								@endif
							@endif
							<div class="room-descriptions__item room-descriptions__item_btn">
								<a class="btn-green" href="#" data-toggle="modal" data-target="#modal-price">
									Записаться на консультацию
								</a>
							</div>
						</div>
{{--						@auth--}}
{{--						<div class="credit-container">--}}
{{--							<div class="accordion-list" data-accordion-list="true">--}}
{{--								<div class="accordion-item">--}}
{{--									<a class="accordion-item__top">--}}
{{--										<span>Банк</span>--}}
{{--										<img src="{{ asset('assets/index/img/arr_down.svg') }}" />--}}
{{--									</a>--}}
{{--									<div class="accordion-item__content">--}}
{{--										<p>Lorem ipsum aute nisi nulla adipisicing in consequat ea incididunt non.</p>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--								<div class="accordion-item">--}}
{{--									<a class="accordion-item__top">--}}
{{--										<span>Срок кредитования</span>--}}
{{--										<img src="{{ asset('assets/index/img/arr_down.svg') }}" />--}}
{{--									</a>--}}
{{--									<div class="accordion-item__content">--}}
{{--										<p>Lorem ipsum aute nisi nulla adipisicing in consequat ea incididunt non.</p>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--								<div class="accordion-item">--}}
{{--									<a class="accordion-item__top">--}}
{{--										<span>Первоначальный взнос</span>--}}
{{--										<img src="{{ asset('assets/index/img/arr_down.svg') }}" />--}}
{{--									</a>--}}
{{--									<div class="accordion-item__content">--}}
{{--										<p>Lorem ipsum aute nisi nulla adipisicing in consequat ea incididunt non.</p>--}}
{{--									</div>--}}
{{--								</div>																--}}
{{--							</div>--}}
{{--							<a href="#" class="btn-link">Рассчитать кредит</a>--}}
{{--						</div>--}}
{{--						@endauth--}}
					</div>
				</div>

				@if(!empty($apartment->custom_attributes->plan_under_text))
					<div class="room-block__bottom room-block__bottom_between d-none-mob">
						<div class="room-block__bottom_text">
							{!! $apartment->custom_attributes->plan_under_text !!}
						</div>
					</div>
				@endif

			</div>
			
			@include('index.components.features')
			
			@if($apartment->custom_attributes->tur_3d)
				<h2 class="title">{{ $apartment->custom_attributes->title_tur_3d ?? '3D Тур' }}</h2>
				<p>Для полного погружения в атмосферу «Зелёной гавани» рекомендуем смотреть в полноэкранном режиме (Full screen).</p>
				<div class="tour-3d">
					{!! $apartment->custom_attributes->tur_3d !!}
				</div>
			@endif
		</div>
	</section>
	@include('index.components.forms.form-excursion')
	<section class="purchase-terms purchase-terms_realty">
		<div class="container mb-60">
			<div class="purchase-terms__top">
				<h2 class="title">Условия покупки </h2>
				<a href="{{ route('index.purchase.terms.index') }}" class="more-link">
					Узнать больше
				</a>
			</div>
			@include('index.components.purchase-terms')
		</div>
		@if(!$sameApartments->isEmpty())
			<div class="container">
				<h1 class="title">Похожие квартиры </h1>
				<div class="more-apartments">
					@foreach($sameApartments as $sameApartment)
						@php($sFloor = $sameApartment->getFloor())
						@php($sHousType = $sameApartment->getHousType())
						<a href="{{ $sameApartment->getHref() }}" class="apartment-item more-apartments__item">
							<img class="apartment-item__img" src="{{ optional($sameApartment->image)->getUrl('sameCard') }}">
							<div class="apartment-item__text-wrap">
								@if($sHousType)
									<span class="apartment-item__text-item">{{ $sHousType->title }}</span>
								@endif
								@if($sFloor)
									@if($sFloor->entrance_number)
										<span class="apartment-item__text-item">{{ $sFloor->entrance_number }} подъезд</span>
									@endif
									@if($sFloor->floor_number)
										<span class="apartment-item__text-item">{{ $sFloor->floor_number }} этаж</span>
									@endif
								@endif
							</div>
							<h3 class="apartment-item__title">{{ $sameApartment->showTitle }}</h3>
						</a>
					@endforeach
				</div>
			</div>
		@endif
		
	</section>
	@include('index.components.forms.form-name-phone')
@endsection