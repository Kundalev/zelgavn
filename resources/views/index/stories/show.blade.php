@extends('index.root')

@section('pageTitle', $article->title)

@section('content')
	<section class="one-new">
		<section class="history-card">
			<div class="container">
				@if($article->subtitle)
					<div class="label-subcaption label-subcaption_yellow history-card__subcaption">{{ $article->subtitle }}</div>
				@endif
				<h2 class="title">{{ $article->title }}</h2>
				<section class="section-content history-card__section-content">
					<div class="dots-block section-content__dots-top"></div>
					<div class="section-content__grid">
						@if($article->preview)
							<img src="{{ optional($article->preview)->getUrl('image_left') }}">
						@endif
						<div class="section-content__col">
							{!! $article->content !!}
						</div>
					</div>
				</section>
			</div>
		</section>
	
		@if($article->sliderImages)
			<section class="content-section">
				<div class="container">
					<div class="dots-block content-section__dots"></div>
					<div class="wide__slider slider horizontal-slider">
						@foreach($article->sliderImages as $image)
							<div class="horizontal-slider__item">
								<img src="{{ optional($image)->getUrl('slider') }}" alt="">
							</div>
						@endforeach
					</div>
				</div>
			</section>
		@endif
	</section>

	@include('index.components.forms.form-name-phone')
@endsection


