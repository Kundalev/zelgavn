@extends('index2024.layouts.layout', ['body_class' => 'p-housing-formats'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('immovables') }}
		@if(optional($immovablesText->custom_attributes)->title)
			<h1 class="b-title-big-2 b-title-big-2_content text-dust">{!! nl2br($immovablesText->custom_attributes->title) !!}</h1>
		@endif
	</div>
	
	<section class="b-s-presintation cut-line-top">
		<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
			<svg class="icon icon-scroll ">
				<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
			</svg>
		</div>
		<div class="b-s-presintation__img-wrap">
			<div class="b-s-presintation__logo-home"></div>
			<img class="b-s-presintation__img" src="{{ optional($immovablesText->mainImage)->getUrl('index') }}" alt="" role="presentation"/>
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<table class="b-s-presintation__table">
				<tr>
					<td>
						@if(optional($immovablesText->custom_attributes)->content_title)
							<span class="b-title-4 text-dust">{{ $immovablesText->custom_attributes->content_title }}</span>
						@endif
					</td>
					<td>
						@if(optional($immovablesText->custom_attributes)->content)
							{!!  $immovablesText->custom_attributes->content !!}
						@endif
					</td>
				</tr>
			</table>
			@if($realtyTypes->isNotEmpty())
				<div class="b-stock__grid">
					@foreach($realtyTypes as $realtyType)
						@include('index2024.realty-type.card', ['wide' => true])
					@endforeach
				</div>
			@endif
		</div>
	</section>

	@if($apartmentTypes->isNotEmpty())
		<section class="b-variants overflow-h">
			<div class="l-container-fix">
				@if(optional($immovablesApartmentTypes->custom_attributes)->title)
					<span class="b-title-2 b-title-2_content-md text-dust-beige">{!! nl2br($immovablesApartmentTypes->custom_attributes->title) !!}</span>
				@endif
				@if(optional($immovablesApartmentTypes->custom_attributes)->content)
					<div class="b-variants__text">
						{!! $immovablesApartmentTypes->custom_attributes->content !!}
					</div>
				@endif
				<div class="b-offer-carousel">
					<div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
						@foreach($apartmentTypes as $apartmentType)
							@if($apartmentType->is_show_block)
								<div>
									@include('index2024.apartment-types.card')
								</div>
							@endif
						@endforeach
					</div>
				</div>
			</div>
		</section>
	@endif
	@include('index2024.partials.purchase_terms')
	@include('index2024.partials.construction_progress')
	@include('index2024.partials.excursion', ['formName' => 'Форма записи на экскурсию'])
@endsection