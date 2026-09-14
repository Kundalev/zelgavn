@extends('index.root')

@section('pageTitle', $parking->title)

@section('content')
	@php($levels = $parking->parkingLevels)
	<section class="cottage-type">
		<div class="container">
			@if(optional($parking->svgImage)->getUrl('index'))
				<h1 class="title">
					{{ $parking->title }}
				</h1>
				<div class="shapes shapes__house">
					@if(!empty($parking->custom_attributes->svg_content))
						<div class="shapes__tutorial">
							<img class="shapes__tutorial-cursor" src="{{ asset('assets/index/img/hand.svg') }}" alt="">
							{{-- <img class="shapes__tutorial-img" src="{{ asset('assets/index/img/shapes__tutorial-img.jpg') }}" alt=""> --}}
							@if(optional($parking->hintImage)->getUrl('hint'))
								<img class="shapes__tutorial-img" src="{{ optional($parking->hintImage)->getUrl('hint') }}" alt="">
							@else
								<img class="shapes__tutorial-img" src="{{ asset('assets/index/img/shapes__tutorial-img.jpg') }}" alt="">
							@endif
							<svg class="shapes__tutorial-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1905 1866">
								<path d="M1655.000,1279.000 L1200.000,1398.000 L1139.000,1386.000 L999.000,1423.000 L799.000,1372.000 L799.000,1341.000 L862.000,1330.000 L862.000,1301.000 L881.000,1296.000 L881.000,1271.000 L476.000,1206.000 L476.000,864.000 L1033.000,750.000 L1655.000,903.000 L1655.000,1279.000 Z" />
								<path d="M476.000,864.000 L1033.000,750.000 L1655.000,903.000 L1655.000,613.000 L1670.000,605.000 L1200.000,328.000 L1131.000,359.000 L1131.000,329.000 L946.000,228.000 L786.000,322.000 L786.000,343.000 L845.000,367.000 L845.000,538.000 L463.000,687.000 L476.000,695.000 L476.000,864.000 Z" />
							</svg>
						</div>
					@endif
					
					<div class="shapes__info">
						<p class="shapes__info-text">
							Наведите курсор на этаж
						</p>
						<p class="shapes__info-text-mobile">
							Выберите этаж
						</p>
						<div class="shapes__info-img">
							<svg width="110" height="109" viewBox="0 0 110 109" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M1.50073 0C1.50073 70.2711 66.3668 102.158 108.16 102.158M108.16 102.158L103 97M108.16 102.158L103 107.315" stroke="white" stroke-width="2" />
							</svg>
						</div>
					</div>
					
					<img class="shapes__img" src="{{ optional($parking->svgImage)->getUrl('index') }}" alt="">
					@if(!$levels->isEmpty())
						<svg class="shapes__svg" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
							@foreach($levels as $parkingLevel)
								<a href="{{ route('index.parkings.level.show', ['type_slug' => $parking->slug, 'level_slug' => $parkingLevel->slug]) }}" 
									data-tooltip="@include('index.parking-levels.tooltip')"
									data-position="static" class="hover">
									{!! $parkingLevel->svg_content !!}
								</a>
								
							@endforeach
						</svg>
					@endif
		{{--			{!! $parking->custom_attributes->svg_content !!}--}}
		
				</div>
			@else
				<h1 class="title">
					{{ $parking->title }}
					@if($parking->custom_attributes->square_value)
						<span>({{ $parking->custom_attributes->square_value }} )</span>
					@endif
				</h1>
				@if(count($parking->sliderTopImages)>0)
					<section class="realty-progress">
						<div class="container">
							<div class="dots-block"></div>
			
							<div class="horizontal-slider">
								@foreach($parking->sliderTopImages as $image)
								<div class="horizontal-slider__item">
									<img src="{{ optional($image)->getUrl('index') }}" alt="">
								</div>
								@endforeach
							</div>
						</div>
					</section>
				@else
					<div class="realty-main__img">
						<div class="dots-block"></div>
						<img src="{{ optional($parking->mainImage)->getUrl('index') }}" alt="">
					</div>
				@endif
			@endif
		</div>
		
		<div class="container">
			@foreach($parking->custom_attributes->contents as $content)
			<div class="cottage-type__inner">
				<div class="subtitle">
					{{ array_get($content, 'short_content') }}
				</div>
				<div class="cottage-type__text">
					{!! array_get($content, 'content') !!}
				</div>
			</div>
			@endforeach
		</div>
	</section>

{{--@include('index.components.features')--}}

@if($parking->custom_attributes->tur_3d)
<div class="plans3d">
	<div class="container">
		<div class="tour-3d">
			<div class="tour-3d__title">{{ $parking->custom_attributes->title_tur_3d }}</div>
			{!! $parking->custom_attributes->tur_3d !!}
		</div>
	</div>
</div>
@endif
@if(!$parking->plans3d->isEmpty())
<div class="plans3d">
	<div class="container">
		<h2 class="title">
			@if($parking->custom_attributes->plan3d_title)
			{{ $parking->custom_attributes->plan3d_title }}
			@else
			3Д планировки
			@endif
		</h2>
		<div class="plans3d__wrap">
			@foreach($parking->plans3d as $image)
				<div class="plans3d__col">
					<div class="plan3d__wrap">
						<a data-fancybox="plan3d" class="plan3d__link" href="{{ optional($image)->getUrl('big', $parking) }}">
							<img src="{{ optional($image)->getUrl('index', $parking) }}" alt="">
						</a>
						@if($image->description)
							<div class="plan3d__description">{!! $image->description !!}</div>
						@endif
					</div>
				</div>
				
			@endforeach
		</div>
	</div>
</div>
@endif

	<section class="purchase-terms purchase-terms_small-pad">
		<div class="container">
			<div class="purchase-terms__top">
				<h2 class="title">
					Условия покупки
				</h2>
			</div>
			@include('index.components.purchase-terms')
		</div>
	</section>


@include('index.components.forms.form-name-phone')
@endsection
