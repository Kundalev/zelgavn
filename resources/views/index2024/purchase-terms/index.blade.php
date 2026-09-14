@extends('index2024.layouts.layout', ['body_class' => 'p-terms-purchase'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('purchase-terms.index') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dust">
			<span>Выгодные </span><br>
			<span class="text-dark-gray">условия покупки </span>
		</h1>
	</div>
	
	<section class="b-s-presintation cut-line-top mb-none">
		<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
			<svg class="icon icon-scroll ">
				<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
			</svg>
		</div>
		<div class="b-s-presintation__img-wrap">
			<div class="b-s-presintation__logo-home"></div>
			@if($textComponent->image)
				<img class="b-s-presintation__img" src="{{ optional($textComponent->image)->getUrl('index') }}" alt="" role="presentation"/>
			@else
				<img class="b-s-presintation__img" src="/assets/index2024/img/terms-purchase.jpg" alt="" role="presentation"/>
			@endif
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<table class="b-s-presintation__table">
				<tr>
					<td>
						<span class="b-title-4 text-dust">{{ $textComponent->custom_attributes->title }}</span>
					</td>
					<td>
						{!! $textComponent->custom_attributes->content !!}
						<a class="b-btn b-btn_lg b-btn_brand b-btn_wide-pads im-popup-link snow-bg snow-top-first" data-href="{{ route('index.popup', 'financial_solution') }}">Подобрать финансовое решение</a>
					</td>
				</tr>
			</table>
			@if($purchaseTerms->isNotEmpty())
				<div class="b-stock__grid b-stock__grid_gap-sm">
					@foreach($purchaseTerms as $purchaseTerm) 
						<a class="b-conditions-card" href="{{ $purchaseTerm->href }}">
							@if($purchaseTerm->preview)
								<img class="b-conditions-card__icon" src="{{ optional($purchaseTerm->preview)->getUrl('index') }}" alt="" role="presentation"/>
							@endif
							<span class="b-title-4 b-conditions-card__title">{{ $purchaseTerm->title }}</span>
							<span class="b-conditions-card__bottom">
								<span class="b-conditions-card__text">
									<p>{{ $purchaseTerm->custom_attributes->preview_content }}</p>
								</span>
								<span class="b-conditions-card__btn">
									<svg class="icon icon-arrow-next b-conditions-card__btn-icon">
									<use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
									</svg>
								</span>
							</span>
						</a>
					@endforeach
				</div>
			@endif
		</div>
	</section>
	@include('index2024.partials.callback', ['formName' => 'Форма консультации по фин инструментам'])
	@include('index2024.inc.about_developer')
@endsection