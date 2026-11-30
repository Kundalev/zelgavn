@extends('index2024.layouts.layout', ['body_class' => 'p-text'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('pages.show', $page) }}
		<div class="b-product__head">
			<h1 class="b-title-big-2 b-title-big-2 text-dark-gray">
				<span>{!! $page->custom_attributes->title !!}</span>
			</h1>
			<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-product__btn-circle">
				<svg class="icon icon-scroll ">
					<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
				</svg>
			</div>
		</div>
	</div>
	@if($page->mainImage)
		<section class="b-s-presintation cut-line-top mb-none">
			<div class="b-s-presintation__img-wrap">
				<div class="b-s-presintation__logo-home"></div>
				<img class="b-s-presintation__img" src="{{ optional($page->mainImage)->getUrl('index') }}" alt="" role="presentation"/>
			</div>
		</section>
	@endif

	@if($page->custom_attributes->content_composite)
		{!! $page->custom_attributes->content_composite !!}
	@else
		<section class="b-s-text">
			<div class="l-container-fix-r">
				{!! $page->custom_attributes->content !!}
			</div>
		</section>
	@endif
	
	@if(in_array($page->slug, ['privacy_policy', 'usloviya-obrabotki'], true))
		@include('index2024.partials.consent-withdrawal')
	@endif
	@include('index2024.partials.text_page_image_slider', ['page' => $page, 'images' => $page->sliderImages])
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection