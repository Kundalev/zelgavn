@extends('index2024.layouts.layout', ['body_class' => 'p-article p-infrastructure'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('pages.about_developer') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">{{ $article->title }}</h1>
	</div>
	<section class="b-s-presintation cut-line-top mb-none">
		<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
			<svg class="icon icon-scroll ">
				<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
			</svg>
		</div>
		<div class="b-s-presintation__img-wrap">
			<div class="b-s-presintation__logo-home"></div>
			@if($article->image)
				<img class="b-s-presintation__img" src="{{ optional($article->image)->getUrl('index') }}" alt="" role="presentation"/>
			@else
				<img class="b-s-presintation__img" src="/assets/index2024/img/about-developer.jpg" alt="" role="presentation"/>
			@endif
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<table class="b-s-presintation__table">
				<tr>
					<td>
						<span class="b-title-4 text-dust">{{ $article->custom_attributes->info_title }}</span>
					</td>
					<td>
						{!!  $article->custom_attributes->info_content !!}
					</td>
				</tr>
			</table>
			<section class="b-s-info">
				<img class="b-s-info__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation"/>
				<span class="b-title-3 b-title-3_content-sm text-dust">{!!  $article->custom_attributes->content_title !!}</span>
				<div class="b-s-info__text">
					{!!  $article->custom_attributes->content !!}
				</div>
				<div class="b-btns-row">
					<a class="b-btn b-btn_lg b-btn_dust snow-bg snow-top-second" href="https://a-100development.by" target="_blank" >
						<span>Сайт «А-100 Девелопмент» 	</span>
						<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
					</a>
				</div>
			</section>
			
			@if($slides->isNotEmpty())
				<span class="b-label-title b-label-title_beige">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Наши проекты </span></span>
					<span class="b-title-2 b-title-2_content text-dust-beige">Портфолио <br/> <span class="text-dust">проектов</span>
				</span>
				<div class="b-stock__grid">
					@foreach($slides as $slide)
						@php
							$wide = $loop->last && $loop->odd;
						@endphp
						<article class="b-card-offer b-card-offer_second {{ $wide ? 'b-card-offer_full' : ''}}">
							@if($slide->custom_attributes->site_url)
								<a class="b-card-offer__bg" href="{{ $slide->custom_attributes->site_url }}" target="_blank" rel="nofollow" style="background-image: url({{ $wide ? optional($slide->image)->getUrl('wide') : optional($slide->image)->getUrl('index')}});"></a>
							@else
								<div class="b-card-offer__bg" style="background-image: url({{ $wide ? optional($slide->image)->getUrl('wide') : optional($slide->image)->getUrl('index')}});"></div>
							@endif
							<span class="b-title-2 b-card-offer__title-numb">{{ str_pad($loop->index+1, 2, '0', STR_PAD_LEFT) }}</span>
							<div class="b-card-offer__content">
								<div class="b-card-offer__bottom">
									<span class="b-title-2 b-card-offer__title b-card-offer__title_md">{{ $slide->custom_attributes->title }}</span>
									<div class="b-card-offer__text">
										@if($slide->custom_attributes->address)
											<p>{{ $slide->custom_attributes->address }}</p>
										@endif
										@if($slide->custom_attributes->status)
											<span class="b-card-offer__label"> 
												<svg class="icon icon-checkbox-circled ">
													<use xlink:href="/assets/index2024/img/sprite.svg#checkbox-circled"></use>
												</svg>
												<span>{{ $slide->custom_attributes->status }}</span>
											</span>
										@endif
									</div>
									@if($slide->custom_attributes->site_url)
										<a class="b-btn b-btn_beige b-btn_lg b-card-offer__btn snow-bg snow-top-third" href="{{ $slide->custom_attributes->site_url }}" target="_blank" rel="nofollow">Подробнее</a>
									@endif
								</div>
							</div>
						</article>
					@endforeach
				</div>
			@endif
		</div>
	</section>
	<section class="b-s-developer" style="background-image: url(/assets/index2024/img/developer.png)">
		<div class="l-container-fix">
			<div class="b-dev">
				<span class="b-label-title b-label-title_dust">
				<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
				<span>Надежный девелопер</span></span>
				<span class="b-title-2 b-title-2_content text-dust developer-gray-title">{!! $aboutDeveloper->custom_attributes->title !!}</span>
				<div class="b-text b-dev__text">
					{!! $aboutDeveloper->custom_attributes->description !!}
				</div>
				<a class="b-btn b-btn_lg b-btn_dust snow-bg snow-top-second" href="{{ route('index.contacts.index') }}">
					<span>Офис продаж</span>
					<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
				</a>
			</div>
		</div>
	</section>
@endsection