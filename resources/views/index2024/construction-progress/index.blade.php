@extends('index2024.layouts.layout', ['body_class' => 'p-contruction-process'])

@section('content')
	<div class="l-container-base">
		{{ Breadcrumbs::render('construction_progress.index') }}
		<h1 class="b-title-2 b-title-2_content-md text-dark-gray">
			<span>Ход строительства</span>
		</h1>
		<div class="b-head-text">
			@if($photoReportCurrent->custom_attributes->content)
				{!! $photoReportCurrent->custom_attributes->content !!}
			@endif
		</div>
	</div>
	<section class="b-s-presintation mb-none">
		<div class="b-s-presintation__dates-wrap">
			@if($photoReports->isNotEmpty())
				<div class="b-dates-slider b-s-presintation__dates">
					<div class="l-container-fix" dates-slider="true">
						<div class="b-dates-slider__list">
							@foreach($photoReports as $photoReport)
									<div class="b-dates-slider__slide">
										<a class="b-date-link {{ $photoReport->id == $photoReportCurrent->id  ? 'b-date-link_act' : '' }}" href="{{ $photoReport->href }}">
											<span class="b-date-link__title">{{ __('dates.month.long.' . $photoReport->date->month ) }}</span>
											<span class="b-subtitle-1">{{ $photoReport->date->year }}</span>
											<span class="b-date-link__line"> </span>
                                            {{--<span class="b-date-link__caption">{{ $photoReport->images->count() }} фото</span>--}}
										</a>
									</div>
							@endforeach
						</div>
					</div>
				</div>
			@endif
			@if($photoReportCurrent->images->isNotEmpty())
				<div class="b-s-presintation__slider-wrap">
					<div class="b-nav-slider" data-presintation-nav="true">
						<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
							<img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
						</button>
						<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
							<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
						</button>
					</div>
					<div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000">
						@foreach($photoReportCurrent->images as $image)
							<div>
								<a class="b-s-presintation__img-wrap" data-fancybox="gallery" href="{{ optional($image)->getUrl('index') }}">
									<img class="b-s-presintation__img b-s-presintation__img_center b-s-presintation__img_lg" src="{{ optional($image)->getUrl('large') }}" alt="" role="presentation"/>
								</a>
							</div>
						@endforeach
					</div>
				</div>
			@endif
		</div>
	</section>
	@include('index2024.inc.about_developer')
@endsection
