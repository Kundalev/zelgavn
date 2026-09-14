@extends('index2024.layouts.layout', ['body_class' => 'p-floor'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('floors.show', $floor) }}
		<h1 class="b-title-big-2 b-title-big-2 text-dark-gray">{{ $floor->title }}</h1>
		<div class="b-floor">
			<div class="b-floor__left">
				@if($floor->compassImage)
					<img class="b-compass b-floor__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}">
				@endif
				<a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-floor__download" href="{{ optional($floor->image)->getUrl() }}" download>
					<svg class="icon icon-download ">
						<use xlink:href="/assets/index2024/img/sprite.svg#download"></use>
					</svg>
					<span class="b-btn-circle__hidden">Скачать план этажа</span>
				</a>
				<div class="b-floor__viewport" style="background-image: url({{ optional($floor->image)->getUrl('index') }});">
					@if(!$apartmentsAll->isEmpty())
						<svg class='b-floor__svg' viewBox="0 0 1115 900" fill="none" xmlns="http://www.w3.org/2000/svg">
							@foreach($apartmentsAll as $apartment)
								@if($apartment->svg_content)
									<a class='b-floor__link' {!! $apartment->showHref ? "href='{$apartment->href}'" : '' !!} data-floor='true' data-rooms='{{ $apartment->rooms }}' data-square='{{ $apartment->square_value }}' data-price='{{ $apartment->status != 5 && $apartment->showPrice ? ($apartment->priceUsd ? "$ ".number_format($apartment->priceUsd, 0,'.', ',')."/byn ".number_format($apartment->priceByn, 0,'.', ',') : '') : '' }}' data-mod='{{ $apartment->apartmentNumber }}' data-caption='квартира' data-status='{{ $apartment->statusData() ? $apartment->statusData()->title : '' }}' data-status-mod='{{ $apartment->statusData() ? $apartment->statusData()->btn_class : '' }}'>
										{!!  $apartment->svg_content !!}
									</a>
								@endif
							@endforeach
						</svg>
					@endif
					<img class="b-floor__img" src="{{ optional($floor->image)->getUrl('index') }}" alt="" role="presentation"/>
				</div>
			</div>
			<div class="b-floor__tooltips" data-tooltips-floor="true"></div>
			@if(!$typeFloorsByFloorNumber->isEmpty())
				<div class="b-floor__right">
					<div class="b-floor-slider-y" data-floor-slider-y="true">
						<button class="b-btn b-btn_transparent b-floor-slider-y__btn" type="button" data-prev="true">
							<svg class="icon icon-arrow-prev ">
								<use xlink:href="/assets/index2024/img/sprite.svg#arrow-prev"></use>
							</svg>
						</button>
						<div class="b-floor-slider-y__wrap">
							<div class="b-floor-slider-y__list" data-list="true">
								@foreach($typeFloorsByFloorNumber as $it)
									<a class="b-floor-link b-floor-slider-y__slide {{ $it->act ? 'js-act' : '' }}" href="{{ $it->href }}">
										<span class="b-title-5 b-floor-link__title">Этаж</span>
										<span class="b-floor-link__number">{{ $it->floor_number }}</span>
										<svg class='b-floor-link__icon b-floor-link__icon_floor' width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
											<mask id="icon-floor-1" fill="white">
												<path fill-rule="evenodd" clip-rule="evenodd" d="M35 0H62V27H35V0ZM35 35H62V62H35V35ZM27 35H0V62H27V35Z"/>
											</mask>
											<path class='b-floor-link__icon-bg' fill-rule="evenodd" clip-rule="evenodd" d="M35 0H62V27H35V0ZM35 35H62V62H35V35ZM27 35H0V62H27V35Z" fill="white"/>
											<path class='b-floor-link__icon-border' d="M62 0H63.5V-1.5H62V0ZM35 0V-1.5H33.5V0H35ZM62 27V28.5H63.5V27H62ZM35 27H33.5V28.5H35V27ZM62 35H63.5V33.5H62V35ZM35 35V33.5H33.5V35H35ZM62 62V63.5H63.5V62H62ZM35 62H33.5V63.5H35V62ZM0 35V33.5H-1.5V35H0ZM27 35H28.5V33.5H27V35ZM0 62H-1.5V63.5H0V62ZM27 62V63.5H28.5V62H27ZM62 -1.5H35V1.5H62V-1.5ZM63.5 27V0H60.5V27H63.5ZM35 28.5H62V25.5H35V28.5ZM33.5 0V27H36.5V0H33.5ZM62 33.5H35V36.5H62V33.5ZM63.5 62V35H60.5V62H63.5ZM35 63.5H62V60.5H35V63.5ZM33.5 35V62H36.5V35H33.5ZM0 36.5H27V33.5H0V36.5ZM1.5 62V35H-1.5V62H1.5ZM27 60.5H0V63.5H27V60.5ZM25.5 35V62H28.5V35H25.5Z" fill="#C1BEB2" mask="url(#icon-floor-1)"/>
										</svg>
									</a>
								@endforeach
							</div>
						</div>
						<button class="b-btn b-btn_transparent b-floor-slider-y__btn" type="button" data-next="true">
							<svg class="icon icon-arrow-next ">
								<use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
							</svg>
						</button>
					</div>
				</div>
			@endif
			@if(!$typeFloorsByEntranceNumber->isEmpty())
				<div class="b-floor__btm">
					<div class="b-floor-slider-x" data-floor-slider-x="true">
						<button class="b-btn b-btn_transparent b-floor-slider-x__btn" type="button" data-prev="true">
							<svg class="icon icon-arrow-prev ">
								<use xlink:href="/assets/index2024/img/sprite.svg#arrow-prev"></use>
							</svg>
						</button>
						<div class="b-floor-slider-x__list" data-list="true">
							@foreach($typeFloorsByEntranceNumber as $it)
								<a class="b-floor-link b-floor-slider-x__slide {{ $it->act ? 'js-act' : '' }}" href="{{ $it->href }}">
									<span class="b-title-5 b-floor-link__title">Подъезд</span>
									<span class="b-floor-link__number">{{ $it->entrance_number }}</span>
									<svg class='b-floor-link__icon' width="36" height="70" viewBox="0 0 36 70" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect class='b-floor-link__icon-bg' x="0.75" y="0.75" width="34.5" height="68.5" fill="white" stroke="#C1BEB2" stroke-width="1.5"/>
										<path class='b-floor-link__icon-border' d="M7 43V47H9V22H7V26M7 43V26M7 43H4M7 26H4" stroke="#C1BEB2" stroke-width="1.5"/>
									</svg>
								</a>
							@endforeach
						</div>
						<button class="b-btn b-btn_transparent b-floor-slider-x__btn" type="button" data-next="true">
							<svg class="icon icon-arrow-next ">
								<use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
							</svg>
						</button>
					</div>
				</div>
			@endif
		</div>
	</div>
	@if(!$apartments->isEmpty())
		<section class="b-s-housing-list">
			<div class="l-container-fix-r">
				<span class="b-label-title b-label-title_dust"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Наши предложения</span></span>
				<span class="b-title-big-2 b-title-big-2_content text-dust">Квартиры <br><span class="text-dark-gray">на этом этаже </span></span>
				<div class="b-housing-list flex-wrap">
					@foreach($apartments as $apartment)
                        @if(in_array($apartment->status, [1,3,5]) )
                            @include('index2024.apartments.card')
                        @endif
					@endforeach
				</div>
			</div>
		</section>
	@endif
	@include('index2024.partials.callback')
	@include('index2024.partials.purchase_terms')
	@include('index2024.partials.bottom_house_type')
@endsection
