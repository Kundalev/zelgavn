@extends('index2024.layouts.layout', ['body_class' => 'p-article'])

@section('content')
		<div class="l-container-fix">
		{{ Breadcrumbs::render('stories.show', $article) }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">
			{{ $article->title }}
		</h1>
	</div>
	@if($article->image)
		<section class="b-s-presintation cut-line-top mb-none">
			<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
				<svg class="icon icon-scroll ">
					<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
				</svg>
			</div>
			<div class="b-s-presintation__img-wrap">
				<div class="b-s-presintation__logo-home"></div>
				<img class="b-s-presintation__img" src="{{ optional($article->image)->getUrl('hero') }}" alt="" role="presentation"/>
			</div>
		</section>
	@endif
	
	<section class="b-s-text">
		<div class="l-container-fix">
			<div class="b-text b-text_lg">
				{!! $article->content !!}
			</div>
		</div>
		@if($article->sliderImages)
			<div class="l-container-fix-r">
				<div class="b-gallery">
					@foreach($article->sliderImages as $image)
						@if($loop->even)
							<img class="b-gallery__img" src="{{ optional($image)->getUrl('slider_369_223') }}" alt="" role="presentation"/>
						@else
							<img class="b-gallery__img" src="{{ optional($image)->getUrl('slider_369_330') }}" alt="" role="presentation"/>
						@endif
					@endforeach
				</div>
			</div>
		@endif
	</section>
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')

@endsection