@extends('index2024.layouts.layout', ['body_class' => 'p-main p-404'])

@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '12-01';
    $end = '01-31';

    $favorite_count = count(session('favorites', []));
    $compare_count = count(session('compare', []));
@endphp

@section('content')

    <div class="l-common-wrap">
    <section class="b-fs b-fs_rf"><img class="b-fs__bg-img" src="{{ asset('assets/index2024/img/404.png') }}" alt="" role="presentation"/>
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
					<span class="b-btn-icon__value" data-js-fav-count="1">{{ $favorite_count }}</span>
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
						@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
							<img class="b-logo__icon-cap cap-main" src="/assets/index2024/img/snow-h.svg" alt="">
						@endif
						<img class="b-logo__icon d-max-sm-none" src="/assets/index2024/img/logo-white.svg" />
						<img class="b-logo__icon d-md-none" src="/assets/index2024/img/logo-white-second.svg" />
					</span>
				@else
					<a class="b-logo" href="/">
						@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
							<img class="b-logo__icon-cap cap-main" src="/assets/index2024/img/snow-h.svg" alt="">
						@endif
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
					<span class="b-btn-icon__value" data-js-fav-count="1">{{ $favorite_count }}</span>
				</a>
				<a class="b-btn-icon" href="{{ route('compare.index') }}">
					<img class="b-btn-icon__icon b-btn-icon__icon_custom-size" src="/assets/index2024/img/comparison-green.svg" alt="" role="presentation"/>
					<span class="b-btn-icon__value" data-js-compare-count="1">{{ $compare_count }}</span>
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
        <div class="b-page-not-found"><span class="b-label-title b-label-title_blur"><img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/><span>страница не найдена</span></span><img class="b-page-not-found__icon" src="{{ asset('assets/index2024/img/404.svg') }}" alt="" role="presentation"/>
          <h1 class="b-page-not-found__title">Кажется, вы свернули с тропы
          </h1>
          <p class="b-page-not-found__text">Этой страницы нет, но путь к вашему дому найдется.
          </p>
          <div class="b-page-not-found__btns-wrap"><a class="b-btn b-btn_lg b-btn_brand" href="/">На главную</a><a class="b-btn b-btn_lg b-btn_l-gray" href="/realty-search"><span>Выбрать квартиру</span><img class="b-btn__icon" src="../img/arr-r.svg" alt="" role="presentation"/></a>
          </div>
        </div>
      </section>
    </div>

@endsection
