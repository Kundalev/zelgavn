@extends('index.root')

@section('pageTitle', $floor->title)

@section('content')
	@php($apartments = $floor->apartments()->where('status','!=', 0)->whereHas('image')->get())
	@php($apartmentsAll = $floor->apartmentsAll)
	
	<section class="content-wrap">
		@if(!$houseType->is_disabled)
			<div class="container">
				<a href="{{ route('index.house.type.show', ['slug' => $houseType->slug]) }}" class="b-custom-link b-custom-link_lg">
					<img class="b-custom-link__arrow" src="/img/arr-back.svg"/>
					<span>{{ $houseType->title }}</span>
				</a>
			</div>
		@endif
		<section class="floor-plan floor-plan_single">
			<div class="container">
				<h1 class="title">{{ $floor->title }}</h1>
				<div class="floor-plan__inner floor-plan_mob-row">
					<div class="shapes" id="cityhouse_1-floor">
						<img class="shapes__img" src="{{ optional($floor->image)->getUrl('index') }}" alt="">
						@if(!$apartmentsAll->isEmpty())
							<svg class="shapes__svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1115 900">
								@foreach($apartmentsAll as $apartment)
									@if($apartment->svg_content)
										<a class="mob-double-tap" 
										@if(!$apartment->is_disabled && (!$apartment->status || $apartment->status != 2))
											href="{{ route('index.house.type.apartment.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug, 'apartment_slug' => $apartment->slug]) }}"
										@endif
										data-position="static" data-template-class="custom-tooltip pointer-none" data-tooltip-class="custom-tooltip custom-tooltip_floor pointer-none 
											@if($apartment->status == 1)
												selling
											@elseif($apartment->status == 3)
												booked
											@else
												sold
											@endif
										"
											data-tooltip="@include('index.apartment.tooltip')">
											{!!  $apartment->svg_content !!}
										</a>
									@endif
								@endforeach
							</svg>
						@endif
					</div>
					<div class="floor-plan__side">
						@if(!$typeFloorsByFloorNumber->isEmpty())
							<div class="floors-carousel-wrap">
								<div class="floors-carousel-wrap__controls js-floors-controls">
									<button class="floors-carousel-wrap__btn">
										<img src="/img/big-arr-top.svg"/>
									</button>
									<button class="floors-carousel-wrap__btn">
										<img src="/img/big-arr-bottom.svg"/>
									</button>
								</div>
							
								<div class="floors-carousel js-floors-carousel">
									@foreach($typeFloorsByFloorNumber as $it)
										<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $it->slug]) }}" data-index="{{ $loop->index }}" class="floor-item {{ $it->act ? 'floor-item_act' : '' }}">
											<div class="floor-item__row">
												<div class="floor-item__window"></div>
												<div class="floor-item__window"></div>
											</div>
											<div class="floor-item__text-wrap">
												<h1 class="floor-item__title">{{ $it->floor_number }}</h1>
												<span>этаж</span>
											</div>
										</a>
									@endforeach
								</div>
							</div>
						@endif
					</div>
				</div>
				@if(!$typeFloorsByEntranceNumber->isEmpty())
					<div class="floor-plan__entrances">
						<div class="floor-plan__top-btn">
							<a href="{{ optional($floor->image)->getUrl('index') }}" class="b-btn b-btn_transparent b-btn_md b-btn_green-text" download>
								<img src="/img/download.svg" class="b-btn__icon">
								<span>скачать план этажа</span>
							</a>
						</div>
						<div class="entrances-carousel-wrap">
							<div class="entrances-carousel-wrap__controls js-entrances-controls">
								<button class="entrances-carousel-wrap__btn">
									<img src="/img/big-arr-l.svg"/>
								</button>
								<button class="entrances-carousel-wrap__btn">
									<img src="/img/big-arr-r.svg"/>
								</button>
							</div>
							<div class="entrances-carousel js-entrances-carousel">
								@foreach($typeFloorsByEntranceNumber as $it)
									<div>
										<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $it->slug]) }}" data-index="{{ $loop->index }}" class="entrance-item {{ $it->act ? 'entrance-item_act' : '' }}">
											<div class="entrance-item__content">
												<div class="entrance-item__text-wrap">
													<h1 class="entrance-item__title">{{ $it->entrance_number }}</h1>
													<span>подъезд</span>
												</div>
												<img src="/img/entrance-door.svg" class="entrance-item__img"/>
											</div>
										</a>
									</div>
								@endforeach
							</div>
							<div class="floor-plan__bottom-btn">
								<a href="{{ optional($floor->image)->getUrl('index') }}" class="b-btn b-btn_transparent b-btn_md b-btn_green-text">
									<img src="/img/download.svg" class="b-btn__icon">
									<span>скачать план этажа</span>
								</a>
							</div>
						</div>
					</div>
					@if(!$apartments->isEmpty())
						<div class="room-list">
							<h3 class="room-list__title">Квартиры в подъезде<h3/>
							@foreach($apartments as $apartment)
								<article class="room-item room-list__item">
									<div class="room-item__col">
										<img class="room-item__img" src="{{ optional($apartment->image)->getUrl('preview') }}">
									</div>
									<div class="room-item__col">
										<div class="room-item__top-titles-wrap">
											<span class="room-item__top-title">{{ $houseType->title }}</span>
											@if($floor->entrance_number)
												<span class="room-item__top-title">{{ $floor->entrance_number }} подъезд</span>
											@endif
											@if($floor->floor_number)
												<span class="room-item__top-title">{{ $floor->floor_number }} этаж</span>
											@endif
										</div>
										<h3 class="room-item__title">{{ $apartment->showTitle }}</h3>
										<div class="room-item__bottom">
											<div class="room-item__btns-wrap">
{{--												<a class="b-custom-btn b-custom-btn_white room-item__btn" data-tooltip="<span class='custom-tooltip__title custom-tooltip__title_sm'>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod</span>" data-tooltip-class="custom-tooltip custom-tooltip_sm" data-position="default">--}}
{{--													<span class="b-custom-btn__text">Квартира без отделки</span>--}}
{{--													<span class="b-hint">?</span>--}}
{{--												</a>--}}
												@if($apartment->statusData())
													<span class="b-custom-btn {{ $apartment->statusData()->btn_class }} room-item__btn">
														<span class="b-custom-btn__text">{{ $apartment->statusData()->title }}</span>
													</span>
												@endif
											</div>
										</div>
									</div>
									<div class="room-item__col">
										<a href="{{ route('index.house.type.apartment.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug, 'apartment_slug' => $apartment->slug]) }}" class="b-btn b-btn_transparent room-item__btn-more">
											<span class="room-item__btn-more-text">Подробнее</span>
											<img class="room-item__btn-img" src="/img/arr-next.svg">
										</a>
									</div>
								</article>
							@endforeach
						</div>
					@endif
				@endif
			
			</div>
		</section>
	</section>
	@include('index.components.forms.form-name-phone')
@endsection