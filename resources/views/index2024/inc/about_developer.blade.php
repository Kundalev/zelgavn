@if($aboutDeveloper)
	@section('about_developer')
		<div class="b-dev">
			<div class="b-label-title-wrap">
				<span class="b-label-title b-label-title_white-green">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Надежный девелопер</span>
				</span>
			</div>
			<span class="b-title-2 b-title-2_content text-l-green b-s-level__title">{!! $aboutDeveloper->custom_attributes->title !!}</span>
			<div class="b-dev__grid">
				<div class="b-dev__grid-l">
					<div class="b-dev-exp">
						@if($aboutDeveloper->custom_attributes->years)
							<div class="b-dev-exp__title">
								<span>{{ $aboutDeveloper->custom_attributes->years }}</span><span class="b-dev-exp__subtitle"></span>
							</div>
							<span class="b-dev-exp__caption">лет опыта на рынке</span>
						@endif
					</div>
					<a class="b-btn b-btn_lg b-btn_brand b-btn_full snow-bg snow-top-first" href="{{ route('index.contacts.index') }}">
						<span>Офис продаж</span>
						<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
					</a>
				</div>
				<div class="b-dev__grid-r">
					<div class="b-text b-dev__text">
						{!! $aboutDeveloper->custom_attributes->description !!}
					</div>
				</div>
			</div>
		</div>
	@endsection
	
	@if(request()->is('/'))
		@yield('about_developer')
	@else
		<section class="b-s-developer" style="background-image: url(/assets/index2024/img/developer.png)">
			<div class="l-container-base">
				@yield('about_developer')
			</div>
		</section>
	@endif
@endif