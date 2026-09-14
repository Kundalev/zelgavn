@extends('index2024.layouts.layout', ['body_class' => 'p-housing-formats'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('immovables') }}
		@if(optional($finishingsText->custom_attributes)->title)
			<h1 class="b-title-big-2 b-title-big-2_content text-dust">{!! nl2br($finishingsText->custom_attributes->title) !!}</h1>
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
			<img class="b-s-presintation__img" src="{{ optional($finishingsText->mainImage)->getUrl('index') }}" alt="" role="presentation"/>
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<table class="b-s-presintation__table">
				<tr>
					<td>
						@if(optional($finishingsText->custom_attributes)->content_title)
							<span class="b-title-4 text-dust">{{ $finishingsText->custom_attributes->content_title }}</span>
						@endif
					</td>
					<td>
						@if(optional($finishingsText->custom_attributes)->content)
							{!!  $finishingsText->custom_attributes->content !!}
						@endif
					</td>
				</tr>
			</table>
			@if($finishings->isNotEmpty())
				<div class="b-stock__grid">
					@foreach($finishings as $finishing)
						@include('index2024.finishings.card', ['wide' => true])
					@endforeach
				</div>
			@endif
		</div>
	</section>
	
	@include('index2024.partials.purchase_terms')
	@include('index2024.partials.construction_progress')
	@include('index2024.partials.excursion')
@endsection