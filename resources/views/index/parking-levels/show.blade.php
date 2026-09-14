@extends('index.root')

@section('pageTitle', $parkingLevel->title)

@section('content')
	@php($carplaces = $parkingLevel->carplaces()->where('status','!=', 0)->whereHas('image')->get())
	@php($carplacesAll = $parkingLevel->carplacesAll)
	
	<section class="content-wrap set-tooltip-scroll-pos">
		@if(!$parking->is_disabled)
			<div class="container">
				<a href="{{ route('index.house.type.show', ['slug' => $parking->slug]) }}" class="b-custom-link b-custom-link_lg">
					<img class="b-custom-link__arrow" src="/img/arr-back.svg"/>
					<span>{{ $parking->title }}</span>
				</a>
			</div>
		@endif
		<section class="floor-plan floor-plan_single">
			<div class="container">
				<h1 class="title">{{ $parkingLevel->title }}</h1>
				<div class="floor-plan__inner floor-plan_mob-row">
					<div class="shapes" id="cityhouse_1-floor">
						<img class="shapes__img" src="{{ optional($parkingLevel->image)->getUrl('index') }}" alt="">
						@if(!$carplacesAll->isEmpty())
							<svg class="shapes__svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1115 900">
								@foreach($carplacesAll as $carplace)
									@if($carplace->svg_content)
										<a class="mob-double-tap hover"
										data-position="static" data-template-class="custom-tooltip" data-tooltip-class="custom-tooltip custom-tooltip_parking js-tooltip-out-dont-destroy
											@if($carplace->status == 1)
												selling
											@elseif($carplace->status == 3)
												booked
											@else
												sold
											@endif
										"
											data-tooltip="@include('index.carplaces.tooltip')">
											{!!  $carplace->svg_content !!}
										</a>
									@endif
								@endforeach
							</svg>
						@endif
					</div>
					<div class="floor-plan__side">
						@if(!$typeLevelsByNumber->isEmpty())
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
									@foreach($typeLevelsByNumber as $it)
										<a href="{{ route('index.parkings.level.show', ['type_slug' => $parking->slug, 'level_slug' => $it->slug]) }}" data-index="{{ $loop->index }}" class="floor-item {{ $it->act ? 'floor-item_act' : '' }}">
											<div class="floor-item__row">
												<div class="floor-item__window"></div>
												<div class="floor-item__window"></div>
											</div>
											<div class="floor-item__text-wrap">
												<h1 class="floor-item__title">{{ $it->level_number }}</h1>
												<span>Уровень</span>
											</div>
										</a>
									@endforeach
								</div>
							</div>
						@endif
					</div>
				</div>
				
			</div>
		</section>
		
	</section>
	@include('index.components.forms.form-name-phone')
@endsection