@extends('index2024.layouts.layout', ['body_class' => 'p-main'])

@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '11-01';
    $end = '02-01';

    $favorite_count = count(session('favorites', []));
    $compare_count = count(session('compare', []));
@endphp

@section('content')
	<section class="b-fs">
		<video class="b-fs__video" autoplay="autoplay" muted="muted" playsinline="playsinline" loop="loop" preload="metadata">
			<source src="/assets/index2024/video/winter/desktop.mp4" type="video/mp4" media="(min-width: 769px)">
			<source src="/assets/index2024/video/winter/mobile.mp4" type="video/mp4" media="(max-width: 768px)">
		</video>
		@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
			<div class="w-garland"></div>
			<img class="w-hero__spruce w-hero__spruce--tr" src="/assets/index2024/img/winter/spruce-tr.png" alt="">
			<img class="w-hero__spruce w-hero__spruce--bl" src="/assets/index2024/img/winter/spruce-bl.png" alt="">
			<img class="w-hero__drift w-hero__drift--l" src="/assets/index2024/img/winter/snowdrift-left.png" alt="">
			<img class="w-hero__drift w-hero__drift--r" src="/assets/index2024/img/winter/snowdrift-right.png" alt="">
		@endif
		<style>
			@media(min-width:768px){
				.hidden-desktop{
					display: none;
				}
			}
			@media(max-width:768px){
				.hidden-mobile{
					display: none;
				}
			}
		</style>
		<header class="l-header b-fs__header">
			<div class="l-header__l">
				<div class="b-contacts-drop d-md-none" data-dropdown="true">
					<a class="b-btn-icon" data-dropdown-input="true">
						<img class="b-btn-icon__icon" src="/assets/index2024/img/phone.svg" >
					</a>
					@include('index2024.partials.callback_btn_dropdown', ['formName' => 'Форма заказать звонок (моб версия)'])
				</div>
				<a class="b-btn-icon d-md-none" href="{{ route('favorites.index') }}">
					<img class="b-btn-icon__icon" src="/assets/index2024/img/heart.svg" alt="" role="presentation"/>
					<span class="b-btn-icon__value" data-js-fav-count="1" style="{{ $favorite_count > 0 ? '' : 'display:none' }}">{{ $favorite_count }}</span>
				</a>
				<a class="b-btn-icon d-md-none" href="{{ route('compare.index') }}" aria-label="Сравнение объектов">
					<img class="b-btn-icon__icon b-btn-icon__icon_custom-size" src="/assets/index2024/img/comparison-green.svg" alt="" role="presentation"/>
					<span class="b-btn-icon__value" data-js-compare-count="1" style="{{ $compare_count > 0 ? '' : 'display:none' }}">{{ $compare_count }}</span>
				</a>
				<a class="b-burger" href="#" data-modal-open="burger-menu">
					<span></span>
					<span></span>
					<span> </span>
				</a>
			</div>
			<div class="l-header__c">
				@if(request()->is('/'))
					<span class="b-logo">
						<img class="b-logo__icon d-max-sm-none" src="/assets/index2024/img/logo-white.svg" />
						<img class="b-logo__icon d-md-none" src="/assets/index2024/img/logo-white-second.svg" />
					</span>
				@else
					<a class="b-logo" href="/">
						<img class="b-logo__icon d-max-sm-none" src="/assets/index2024/img/logo-white.svg" />
						<img class="b-logo__icon d-md-none" src="/assets/index2024/img/logo-white-second.svg" />
					</a>
				@endif
				@include('index2024.menus.header')
			</div>
			<div class="l-header__r">
				<div class="b-contacts-drop" data-dropdown="true">
					<a class="b-btn-icon" data-dropdown-input="true">
						<img class="b-btn-icon__icon" src="/assets/index2024/img/phone-white.svg" />
					</a>
					@include('index2024.partials.callback_btn_dropdown', ['formName' => 'Заявка из меню сайта'])
				</div>
				<a class="b-btn-icon" href="{{ route('favorites.index') }}">
					<img class="b-btn-icon__icon" src="/assets/index2024/img/heart.svg" alt="" role="presentation"/>
					<span class="b-btn-icon__value" data-js-fav-count="1" style="{{ $favorite_count > 0 ? '' : 'display:none' }}">{{ $favorite_count }}</span>
				</a>
				<a class="b-btn-icon" href="{{ route('compare.index') }}">
					<img class="b-btn-icon__icon b-btn-icon__icon_custom-size" src="/assets/index2024/img/comparison-green.svg" alt="" role="presentation"/>
					<span class="b-btn-icon__value" data-js-compare-count="1" style="{{ $compare_count > 0 ? '' : 'display:none' }}">{{ $compare_count }}</span>
				</a>
{{--				@if(setting('sales_phone'))--}}
{{--					<div class="b-contact-item">--}}
{{--						<span class="b-contact-item__title">офис продаж</span>--}}
{{--						<a class="b-contact-item__link" href="tel:{{ phone(setting('sales_phone')) }}">{{ setting('sales_phone') }}</a>--}}
{{--					</div>--}}
{{--				@endif--}}
				<button class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" type="button" data-dropdown-custom="choose-property" aria-expanded="true">Выбрать недвижимость</button>
			</div>
		</header>
		<div class="b-fs__pattern"></div>
		<div class="l-container-fix b-fs__container">
			<div class="b-fs__content">
				<h1 class="b-title-1">{!! $firstScreen->custom_attributes->title !!}</h1>
			</div>
		</div>
		@if($fsArticles->isNotEmpty())
			<div class="b-fs__side-news">
				<span class="b-subtitle b-fs__side-subtitle">Новости жк</span>
				<div class="b-side-news">
					@foreach($fsArticles as $article)
						<div class="b-side-news__item">
							<article class="b-news-sm">
								<a class="b-news-sm__link-layout" href="{{ $article->href }}"></a>
								<div class="b-news-sm__grid">
									<div class="b-news-sm__content">
										<span class="b-title-5 b-news-sm__title">{{ $article->main_title ?: $article->title }}</span>
										<p class="b-news-sm__text">{{ $article->short_content }}</p>
									</div>
										<a href="{{ $article->href }}">
										<div class="b-news-sm__link-wrap">
										<svg class="icon icon icon-arrow-right ">
											<use xlink:href="/assets/index2024/img/sprite.svg#arrow-right"></use>
										</svg>
										</div>
										</a>
								</div>
							</article>
						</div>
					@endforeach
					<div class="b-side-news__more-wrap">
						<a class="b-side-news__more" href="{{ route('index.news.index') }}">Все новости</a>
					</div>
				</div>
			</div>
		@endif
	</section>
	<section class="b-s-territory">
		<div class="b-s-territory__top">
			@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
				<div class="w-intro__pattern"></div>
			@endif
			<div class="l-container-base">
				<div class="b-s-territory__text">
					{!! $territory->custom_attributes->before_content !!}
				</div>
			</div>
			@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
				<img class="w-intro__bird" src="/assets/index2024/img/winter/bullfinch.png" alt="">
			@endif
		</div>

		<div class="b-gradient-white__bg">
		</div>

		<div class="b-s-territory__bg" >
			<style>
				.b-s-territory__bg::before{
					height: 0;
				}
			</style>
			<span class="b-s-territory__clouds"></span>
			<div class="b-map-ter" style="background-image: url(/assets/index2024/img/index-map.jpg)"></div>
		</div>

{{--		<div class="b-s-territory__bg">--}}
{{--			<span class="b-s-territory__clouds"></span>--}}
{{--			<div class="b-map-ter" id="map-main" data-img-path="/assets/map"></div>--}}
{{--		</div>--}}
{{--		@prepend('scripts')--}}
{{--			<script>--}}
{{--				var mainMapPoints = JSON.parse(@json($mapPointsDataJson));--}}
{{--			</script>--}}
{{--		@endprepend--}}


		<div class="b-s-territory__bottom">
			<div class="l-container-fix">
				<div class="b-s-territory__top-btn-wrap">
					<a class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" href="{{ route('index.map.index') }}">Смотреть генплан</a>
				</div>

{{--				<a class="b-label-title b-label-title_green" href="{{ route('index.map.index') }}">--}}
{{--					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>--}}
{{--					<span>Генплан</span>--}}
{{--				</a>--}}
				<div class="b-s-territory__top-title">
					<span class="b-title-2">{!! $territory->custom_attributes->title !!}</span>
					<a class="b-img-link" href="/360">
						<img class="b-img-link__img" loading="lazy" src="/assets/index2024/img/circle-btn.svg" alt="" role="presentation"/>
					</a>
				</div>
				<div class="b-s-territory__data">
					<div class="b-s-territory__data-l">
						<div class="b-square">
							<span class="b-square__title"><span class="b-square__title-big">{{ $territory->custom_attributes->square }}</span>га</span>
							<span class="b-square__caption">Масштабный комплекс</span>
						</div>
					</div>
					<div class="b-s-territory__data-r">
						<div class="b-s-territory__data-text">
							{!! $territory->custom_attributes->content !!}
						</div>
						<div class="b-s-territory__btn-row">
							<a class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" href="{{ route('index.infrastructure.index') }}">
								<span>Узнать больше</span>
								<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
							</a>
							<a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('index.map.index') }}">
								<span>Интерактивный план</span>
							</a>
						</div>
					</div>
				</div>
				@if($advantages->isNotEmpty())
					<div class="b-ter-carousel">
						<div class="b-ter-carousel__carousel" data-territory-carousel="true">
							@foreach($advantages as $advantage)
								<div>
									<article class="b-ter-card">
										<div class="b-ter-card__bg" style="background-image: url({{ optional($advantage->cardImage)->getUrl('card') }});"></div>
										<a class="b-ter-card__layout-link" href="{{ $advantage->href }}"></a>
										<div class="b-ter-card__content">
											<div class="b-ter-card__icon-wrap">
										<img class="b-ter-card__icon" loading="lazy" src="{{ optional($advantage->imageSmall)->getUrl('small') }}" alt="" role="presentation"/>
											</div>
											<span class="b-title-4 b-ter-card__title">{{ $advantage->title }}</span>
											<div class="b-ter-card__bottom">
												<div class="b-ter-card__text">
													<p>{{ $advantage->short_content }}</p>
												</div>
												<div class="b-ter-card__btn">
													<img class="btn-icon" src="/assets/index2024/img/arr-r.svg">
												</div>
											</div>
										</div>
									</article>
								</div>
							@endforeach
						</div>
					</div>
				@endif
			</div>
		</div>
	</section>
	<section class="b-s-content">
		<div class="b-s-content__bg-wrap"
		@if(optional($variants->image)->getUrl('index'))
			style="background-image: url({{ optional($variants->image)->getUrl('index') }})"
		@endif
		>
{{--			<a class="b-btn-circle b-btn-circle_md b-btn-circle_l-beige b-selection__btn-add" href="/realty-type/cottages">--}}
{{--				<svg class="icon icon-plus b-btn-circle__icon">--}}
{{--					<use xlink:href="/assets/index2024/img/sprite.svg#plus"></use>--}}
{{--				</svg>--}}
{{--				<span class="b-btn-circle__hidden-text">Это --}}
{{--				<span class="line">коттедж</span></span>--}}
{{--			</a>--}}
		</div>
		@if($realtyTypes->isNotEmpty())
			<div class="b-variants overflow-h">
				<div class="l-container-base">
					<span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
						<span>Форматы недвижимости</span>
					</span>
					<span class="b-title-2 b-title-2_content text-dust-beige">Всё то, чего <span class="text-dust">так не хватает в городе</span></span>
					<div class="b-offer-carousel">
						<div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
							@foreach($realtyTypes as $realtyType)
								<div>
									@include('index2024.realty-type.card')
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		@endif
		<div class="b-selection">
			<div class="b-selection__pattern"></div>
			<div class="l-container-base">
				<span class="b-label-title b-label-title_dust">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Старт продаж</span>
				</span>
				<span class="b-title-2 b-title-2_content-md text-dark-gray">{!! $variants->custom_attributes->title !!}</span>
				<div class="b-selection__content-wrap">
					<div class="b-text b-selection__text">
						{!! $variants->custom_attributes->content !!}
					</div>
					<div class="b-btns-row">
						@if(optional($variants->custom_attributes)->btn1_title && optional($variants->custom_attributes)->btn1_href)
							<a class="b-btn b-btn_lg b-btn_dust snow-bg snow-top-second" href="{{ optional($variants->custom_attributes)->btn1_href }}">
								<span>{{ optional($variants->custom_attributes)->btn1_title }}</span>
								<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
							</a>
						@endif
						@if(optional($variants->custom_attributes)->btn2_title && optional($variants->custom_attributes)->btn2_href)
							<a class="b-btn b-btn_lg b-btn_transparent im-popup-link" href="/popups/callback">
								<span>{{ optional($variants->custom_attributes)->btn2_title }}</span>
							</a>
						@endif
					</div>
				</div>
			</div>
		</div>
	</section>

	@include('index2024.partials.callback')

	@if($story)
		<section class="b-s-about" style="background-image: url({{ optional($story->image)->getUrl('index') }})">
			<div class="b-s-about__bg" style="background-image: url({{ optional($story->image)->getUrl('index') }})"></div>
			<div class="l-container-base">
				<span class="b-label-title b-label-title_transparent">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Жители о комплексе</span>
				</span>
				<span class="b-title-2 b-s-about__title">Что говорят ваши <span class="text-l-beige">будущие соседи</span></span>
				@if($storyRealtyType = optional($story->houseType)->realityTypes->first())
					<div class="b-about-label">
						<span class="b-about-label__title-wrap">{{ $story->subtitle }}</span>
						<div class="b-about-label__wrap">
							<span>Живут в</span>
							<div class="b-realt-item">
								<img class="b-realt-item__icon" loading="lazy" src="{{ optional($storyRealtyType->image)->getUrl('label', $storyRealtyType) }}" alt="" role="presentation"/>
								<span>{{ optional($storyRealtyType->custom_attributes)->title_about ? optional($storyRealtyType->custom_attributes)->title_about : $storyRealtyType->title }}</span>
							</div>
						</div>
					</div>
				@endif
				<div class="b-s-about__content">
					<span class="b-s-about__subtitle">{{ $story->title }}</span>
					<div class="b-text b-s-about__text">
						<p>{!! truncate($story->content, 450) !!}</p>
					</div>
					<div class="b-btns-row">
						<a class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" href="{{ $story->href }}">
							<span>Читать полностью</span>
							<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
						</a>
						<a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('index.stories.index') }}">Больше историй</a>
					</div>
				</div>
			</div>
		</section>
	@endif


	<section class="b-s-developer">
		<div class="l-container-base">
			@if($service)
				<div class="b-s-level">
					<div class="b-s-level__top">
						<img class="b-s-level__top-logo" src="/assets/index2024/img/24-7.svg" alt="" role="presentation"/>
						<span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Круглосуточная забота</span></span>
					</div>
					<span class="b-title-2 text-dust-beige b-s-level__title">{!! $service->custom_attributes->title !!}</span>
					<div class="b-text">
						{!! $service->custom_attributes->content !!}
					</div>
					<div class="b-triggers b-s-level__triggers">
						<div class="b-triggers__col">
							<article class="b-trigger-item">
								<div class="b-trigger-item__icon-wrap">
									<img class="b-trigger-item__icon" src="/assets/index2024/img/ico-comfort-1.svg" alt="" role="presentation"/>
								</div>
								<div class="b-trigger-item__text">
									<p>Технический персонал находится на территории объекта 100% рабочего времени</p>
								</div>
							</article>
						</div>
						<div class="b-triggers__col">
							<article class="b-trigger-item">
								<div class="b-trigger-item__icon-wrap">
									<img class="b-trigger-item__icon" src="/assets/index2024/img/ico-comfort-2.svg" alt="" role="presentation"/>
								</div>
								<div class="b-trigger-item__text">
									<p>Мобильное приложение и другие программные продукты</p>
								</div>
							</article>
						</div>
						<div class="b-triggers__col">
							<article class="b-trigger-item">
								<div class="b-trigger-item__icon-wrap">
									<img class="b-trigger-item__icon" src="/assets/index2024/img/ico-comfort-3.svg" alt="" role="presentation"/>
								</div>
								<div class="b-trigger-item__text">
									<p>Собственное оборудование и инвентарь</p>
								</div>
							</article>
						</div>
						<div class="b-triggers__col">
							<article class="b-trigger-item">
								<div class="b-trigger-item__icon-wrap">
									<img class="b-trigger-item__icon" src="/assets/index2024/img/ico-comfort-4.svg" alt="" role="presentation"/>
								</div>
								<div class="b-trigger-item__text">
									<p>Клиентский центр и аварийная служба 24/7</p>
								</div>
							</article>
						</div>
					</div>
				</div>
			@endif
			@include('index2024.inc.about_developer')
		</div>
	</section>

@endsection
