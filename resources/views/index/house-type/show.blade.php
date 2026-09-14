@extends('index.root')

@section('pageTitle', $houseType->title)

@section('content')
	@php($floors = $houseType->floors()->get())
<section class="cottage-type">
	<div class="container">
		@if(optional($houseType->svgImage)->getUrl('index'))
			<h1 class="title">
				{{ $houseType->title }} <span>({{ $houseType->custom_attributes->square_value }})</span>
			</h1>
			<div class="shapes shapes__house">
				@if(!empty($houseType->custom_attributes->svg_content))
					<div class="shapes__tutorial">
						<img class="shapes__tutorial-cursor" src="{{ asset('assets/index/img/hand.svg') }}" alt="">
						{{-- <img class="shapes__tutorial-img" src="{{ asset('assets/index/img/shapes__tutorial-img.jpg') }}" alt=""> --}}
						@if(optional($houseType->hintImage)->getUrl('hint'))
						<img class="shapes__tutorial-img" src="{{ optional($houseType->hintImage)->getUrl('hint') }}" alt="">
						@else
						<img class="shapes__tutorial-img" src="{{ asset('assets/index/img/shapes__tutorial-img.jpg') }}" alt="">
						@endif
						<svg class="shapes__tutorial-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1905 1866">
							<path d="M1655.000,1279.000 L1200.000,1398.000 L1139.000,1386.000 L999.000,1423.000 L799.000,1372.000 L799.000,1341.000 L862.000,1330.000 L862.000,1301.000 L881.000,1296.000 L881.000,1271.000 L476.000,1206.000 L476.000,864.000 L1033.000,750.000 L1655.000,903.000 L1655.000,1279.000 Z" />
							<path d="M476.000,864.000 L1033.000,750.000 L1655.000,903.000 L1655.000,613.000 L1670.000,605.000 L1200.000,328.000 L1131.000,359.000 L1131.000,329.000 L946.000,228.000 L786.000,322.000 L786.000,343.000 L845.000,367.000 L845.000,538.000 L463.000,687.000 L476.000,695.000 L476.000,864.000 Z" />
						</svg>
					</div>
				@endif
	
@if (Request::url() !== 'https://zelgavan.by/house-type/linehouse')
	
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
	
@endif
	
				<img class="shapes__img" src="{{ optional($houseType->svgImage)->getUrl('index') }}" alt="">
				@if(!$floors->isEmpty())
					<svg class="shapes__svg" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
						@foreach($floors as $floor)
							<a href="{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug]) }}" 
								data-tooltip="@include('index.floor.tooltip')"
								data-position="static" class="hover">
								{!! $floor->svg_content !!}
							</a>
							
						@endforeach
					</svg>
				@endif
	{{--			{!! $houseType->custom_attributes->svg_content !!}--}}
	
			</div>
		@else
			<h1 class="title">
				{{ $houseType->title }}
				@if($houseType->custom_attributes->square_value)
					<span>({{ $houseType->custom_attributes->square_value }} )</span>
				@endif
			</h1>
			@if(count($houseType->sliderTopImages)>0)
				<section class="realty-progress">
					<div class="container">
						<div class="dots-block"></div>
		
						<div class="horizontal-slider">
							@foreach($houseType->sliderTopImages as $image)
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
					<img src="{{ optional($houseType->mainImage)->getUrl('index') }}" alt="">
				</div>
			@endif
		@endif
	</div>
	
@if(!$floors->isEmpty() && in_array($houseType->getRealityTypeId(),[11]) && !in_array($houseType->id, [28,23,32,30,27]))
	@if($houseType->apartmentsCt > 0)
		@php($form_title =  str_replace(['Ситихаус','Лайнхаус'], ['Ситихаусе','Лайнхаусе'], 'Подобрать свободную квартиру в '.$houseType->title))
		@include('index.components.horizontal_search',['without_realty' => true, 'hous_type_id' => $houseType->id, 'form_title' => $form_title])
	@endif
@endif
	<div class="container">
		@foreach($houseType->custom_attributes->contents as $content)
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



@include('index.components.features')

@foreach($houseType->schemas as $key=>$schema)
<section class="floor-plan">
	<div class="container">
		<div class="floor-plan__inner">
			<div class="floor-plan__square">
				<div class="subtitle">
					{{ $schema->custom_attributes->title }}
				</div>
				<table class="floor-plan__table">
					{{--<thead>
                            <tr>
                                <td>Наименование</td>
                                <td>кв.м</td>
                            </tr>
                            </thead>--}}
					<tbody>
						@foreach($schema->custom_attributes->square_items as $name => $value)
						<tr>
							<td>{{ $name }}</td>
							<td>{{ $value }}</td>
						</tr>
						@endforeach
						<tr>
							<td>{{ $schema->custom_attributes->full_square_name }}</td>
							<td>{{ $schema->custom_attributes->full_square_value }}</td>
						</tr>
					</tbody>
				</table>
			</div>
			@if(count($schema->sliderImages)>0)
			<div class="shapes" id="cityhouse_<?= $key + 1 ?>-floor">
				<img class="shapes__img" src="{{ optional($schema->mainSvgImage[0])->getUrl('big') }}" alt="">
				<svg class="shapes__svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1115 900">
					@php($svgText = $schema->custom_attributes->svg_content_apartment)
					@foreach($schema->sliderImages as $ks => $image)
					<a data-fancybox href="{{ optional($image)->getUrl('svg') }}">
						@if($schema->custom_attributes->svg_content_apartment)
						{!! $svgText[$ks] !!}
						@endif
					</a>
					@endforeach
				</svg>
			</div>

			@else
			<div class="floor-plan__img">
				<a data-fancybox="cottage" href="{{ optional($schema->image)->getUrl('big') }}" tabindex="0">
					<img src="{{ optional($schema->image)->getUrl('index') }}" alt="">
				</a>
			</div>
			@endif
		</div>
		@if($houseType->isTour())
		<a class="btn-green tour center" href="{{ route('index.pages.cottage-tour') }}" target="_blank">
			<svg width="32" height="17">
				<use xlink:href="{{ asset('assets/index/img/vector.svg#3d') }}"></use>
			</svg>
			Тур по коттеджу
		</a>
		@endif
	</div>
</section>
@endforeach
@if($houseType->custom_attributes->tur_3d)
<div class="plans3d">
	<div class="container">
		<div class="tour-3d">
			<div class="tour-3d__title">{{ $houseType->custom_attributes->title_tur_3d }}</div>
			{!! $houseType->custom_attributes->tur_3d !!}
		</div>
	</div>
</div>
@endif
@if(!$houseType->plans3d->isEmpty())
<div class="plans3d">
	<div class="container">
		<h2 class="title">
			@if($houseType->custom_attributes->plan3d_title)
			{{ $houseType->custom_attributes->plan3d_title }}
			@else
			3Д планировки
			@endif
		</h2>
		<div class="plans3d__wrap">
			@foreach($houseType->plans3d as $image)
				<div class="plans3d__col">
					<div class="plan3d__wrap">
						<a data-fancybox="plan3d" class="plan3d__link" href="{{ optional($image)->getUrl('big', $houseType) }}">
							<img src="{{ optional($image)->getUrl('index', $houseType) }}" alt="">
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
