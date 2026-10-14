@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '12-01';
    $end = '01-31';

    $favorite_count = count(session('favorites', []));
    $compare_count = count(session('compare', []));
@endphp

<header class="l-header__wrap" data-scroll-header="true">
	<div class="l-header__top" style="display: none">
		<p class="l-header__top-text"><span class="fs-20__09">%</span>  Кредиты по сниженным ставкам в Ситихаусе 7.12</p>
		<a class="l-header__top-link b-btn b-btn_brand" href="#">Подробнее</a>
	</div>
	<div class="l-header">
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
				<span></span>
			</a>
		</div>
		<div class="l-header__c">
			@if(request()->is('/'))
				<span class="b-logo">
					@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
						<img class="b-logo__icon-cap" src="/assets/index2024/img/snow-h.svg" alt="">
					@endif
					<img class="b-logo__icon" src="/assets/index2024/img/logo-colored.svg" alt="" role="presentation"/>
				</span>
			@else
				<a class="b-logo" href="/">
					@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
						<img class="b-logo__icon-cap" src="/assets/index2024/img/snow-h.svg" alt="">
					@endif
					<img class="b-logo__icon" src="/assets/index2024/img/logo-colored.svg" alt="" role="presentation"/>
				</a>
			@endif
			@include('index2024.menus.header')
		</div>
		<div class="l-header__r">
			<div class="b-contacts-drop" data-dropdown="true">
				<a class="b-btn-icon" data-dropdown-input="true">
					<img class="b-btn-icon__icon" src="/assets/index2024/img/phone.svg" alt="" role="presentation"/>
				</a>
				@include('index2024.partials.callback_btn_dropdown', ['formName' => 'Форма заказать звонок'])
			</div>
			<a class="b-btn-icon" href="{{ route('favorites.index') }}">
				<img class="b-btn-icon__icon" src="/assets/index2024/img/heart.svg" alt="" role="presentation"/>
				<span class="b-btn-icon__value" data-js-fav-count="1" style="{{ $favorite_count > 0 ? '' : 'display:none' }}">{{ $favorite_count }}</span>
			</a>
			<a class="b-btn-icon" href="{{ route('compare.index') }}">
				<img class="b-btn-icon__icon b-btn-icon__icon_custom-size" src="/assets/index2024/img/comparison-green.svg" alt="" role="presentation"/>
				<span class="b-btn-icon__value" data-js-compare-count="1" style="{{ $compare_count > 0 ? '' : 'display:none' }}">{{ $compare_count }}</span>
			</a>
			<a class="b-btn-icon" href="/360">
				<img class="b-btn-icon__icon" src="/assets/index2024/img/360.svg" alt="" role="presentation"/>
			</a>
			<button class="b-btn b-btn_lg b-btn_brand snow-bg snow-top-first" type="button" data-dropdown-custom="choose-property" aria-expanded="true">Выбрать недвижимость</button>
		</div>
	</div>
</header>
