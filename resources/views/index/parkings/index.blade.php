@extends('index.root')

@section('pageTitle', $realtyType->title)

@section('content')
	<section class="realty">
		<div class="container">
			<div class="dots-block"></div>
			<div class="title">
				{{ $realtyType->custom_attributes->head_house_type }}
			</div>
			<div class="realty__inner">
				@foreach($parkings as $parking)
					<div class="realty__item item realty__item_mob-auto-height @if(count($parkings) < 2 || count($parkings) == 4) item_col2 @else item_col3 @endif ">
						<div class="item__img">
							<img src="{{ optional($parking->images()->where('type', 'main')->first())->getUrl('preview_menu') }}" alt="">
						</div>
						<a href="{{ route('index.parkings.show', ['slug' => $parking->slug]) }}" class="item__content">
							<div class="item__desc">
								<div class="item__type item__type_sm">
									{{ $parking->title }}
								</div>
								<div class="item__text"></div>
								@if($parking->custom_attributes->promo)
									<span class="item__discount">{{ $parking->custom_attributes->promo }}</span>
								@endif
							</div>
							<div class="item_desc-bottom">
								@if($parking->carplacesForSellCt > 0)
									<div class="item__desc-list">
										<span class="item__desc-list-icon"><img src="{{ asset('assets/index/img/house_count.svg') }}"/></span>
										<span class="item__desc-list-title">доступно {{ $parking->carplacesForSellCt }} {{ plural(['машиноместо', 'машиноместа', 'машиномест'], $parking->carplacesForSellCt) }}</span>
									</div>
								@endif
							</div>
						</a>
					</div>
				@endforeach
			</div>
		</div>
	</section>

    @if($realtyType->custom_attributes->content)
		<section class="cottage-type padding_custom">
			<div class="container">
				<div class="cottage-type__inner">
					<div class="subtitle">
					 {{ $realtyType->custom_attributes->short_content }}
					</div>
					<div class="cottage-type__text">
					{!! $realtyType->custom_attributes->content !!}
					</div>
				</div>
			</div>
		</section>
    @endif
	<section class="quarter quarter_style">
		<div class="container">
			<div class="quarter__inner">
				<div class="quarter__content">
					<h2 class="title">
						{{ $realtyType->custom_attributes->life_title }}
					</h2>
					<div class="quarter__desc">
						{!! $realtyType->custom_attributes->life_content !!}
					</div>
				</div>
				<div class="quarter__img">
					<div class="dots-block"></div>
					<img src="{{ optional($realtyType->lifeImage)->getUrl('index') }}" alt="">
				</div>
			</div>
		</div>
	</section>
	<section class="realty ">
		<div class="container">
			<div class="tour-3d">
				<div class="tour-3d__title">{{ $realtyType->custom_attributes->title_tur_3d }}</div>
				{!! $realtyType->custom_attributes->tur_3d !!}
			</div>
		</div>
	</section>
	<section class="purchase-terms purchase-terms_realty">
		<div class="container">
			<div class="purchase-terms__top">
				<h2 class="title">
					Условия покупки
				</h2>
				<a href="{{ route('index.purchase.terms.index') }}" class="more-link">
					Узнать больше
				</a>
			</div>
			@include('index.components.purchase-terms')
		</div>
	</section>


	@include('index.components.forms.form-name-phone')

@endsection
